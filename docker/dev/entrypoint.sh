#!/bin/sh
set -eu
# This path is a dedicated named volume; the repository mount stays read-only.
cp -a /opt/project-deps/vendor/. /var/www/html/vendor/
mkdir -p /var/www/html/runtime
chown -R www-data:www-data /var/www/html/runtime
exec docker-php-entrypoint "$@"
