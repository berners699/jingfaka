#!/usr/bin/env bash
set -euo pipefail
# Root-only backups; never write credentials to stdout or pass passwords in argv.
[[ $(id -u) == 0 ]]
command -v mariadb-dump >/dev/null
stamp=$(date -u +%Y%m%dT%H%M%SZ)
dest="/var/backups/jingfaka/$stamp"
install -d -m 0700 "$dest"
umask 077
mariadb-dump --no-defaults --socket=/run/jingfaka-db/mysql.sock --user=root --single-transaction --routines --triggers --events --databases jingfaka > "$dest/database.sql"
tar -czf "$dest/private-and-uploads.tar.gz" -C / etc/jingfaka var/lib/jingfaka/upload
readlink -f /srv/jingfaka/current > "$dest/release.txt"
sha256sum "$dest/database.sql" "$dest/private-and-uploads.tar.gz" > "$dest/SHA256SUMS"
printf 'Backup created: %s\n' "$dest"
