#!/usr/bin/env bash
set -euo pipefail
export DEBIAN_FRONTEND=noninteractive
# Core-only MariaDB packages do not create a global database service.
packages=(php7.0-fpm php7.0-cli php7.0-mysql php7.0-curl php7.0-gd php7.0-mbstring php7.0-xml php7.0-zip php7.0-intl php7.0-bcmath mariadb-server-core mariadb-client-core mariadb-client)
apt-get install -y --no-install-recommends "${packages[@]}"
# Only the newly installed default FPM is disabled; this project has its own unit.
systemctl disable --now php7.0-fpm.service
/usr/bin/php7.0 -v
/usr/bin/php7.0 -m
/usr/sbin/mariadbd --version
command -v mariadb-install-db
command -v mariadb
