#!/usr/bin/env bash
set -euo pipefail
export DEBIAN_FRONTEND=noninteractive
. /etc/os-release
[[ "$ID" == ubuntu && "$VERSION_ID" == 24.04 ]] || { echo 'Expected audited Ubuntu 24.04'; exit 1; }
# Explicit user authorization: 2026-11-15, add Ondrej PHP source for this project.
expected_fingerprint=B8DC7E53946656EFBCE4C1DD71DAEAAB4AD4CAB6
actual_fingerprint=$(curl -fsSL 'https://api.launchpad.net/1.0/~ondrej/+archive/ubuntu/php' | python3 -c 'import json,sys;print(json.load(sys.stdin)["signing_key_fingerprint"])')
echo "Launchpad PPA signing fingerprint: $actual_fingerprint"
[[ "$actual_fingerprint" == "$expected_fingerprint" ]] || { echo "Signing fingerprint mismatch; no source changes made"; exit 1; }
install -d -m 0755 /etc/apt/keyrings
keytmp=$(mktemp)
curl -fsSL "https://keyserver.ubuntu.com/pks/lookup?op=get&search=0x${expected_fingerprint}" > "$keytmp"
gpg --show-keys --with-colons "$keytmp" | awk -F: '$1=="fpr"{print $10}' | grep -qx "$expected_fingerprint"
gpg --dearmor --yes -o /etc/apt/keyrings/jingfaka-ondrej-php.gpg "$keytmp"
chmod 0644 /etc/apt/keyrings/jingfaka-ondrej-php.gpg
printf '%s\n' 'deb [signed-by=/etc/apt/keyrings/jingfaka-ondrej-php.gpg] https://ppa.launchpadcontent.net/ondrej/php/ubuntu noble main' > /etc/apt/sources.list.d/jingfaka-php.list
cat > /etc/apt/preferences.d/jingfaka-php <<'PIN'
Package: *
Pin: origin ppa.launchpadcontent.net
Pin-Priority: 100

Package: php-common
Pin: origin ppa.launchpadcontent.net
Pin-Priority: 501
PIN
apt-get update
apt-cache policy php7.0-fpm php7.0-cli mariadb-server-core
apt-get --simulate install --no-install-recommends php7.0-fpm php7.0-cli php7.0-mysql php7.0-curl php7.0-gd php7.0-mbstring php7.0-xml php7.0-zip php7.0-intl php7.0-bcmath mariadb-server-core mariadb-client-core mariadb-client
