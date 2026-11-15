#!/usr/bin/env bash
set -euo pipefail
install -d -m 0700 /opt/jingfaka/tools
cd /opt/jingfaka/tools
curl -fsSL https://getcomposer.org/installer -o composer-setup.php
expected=$(curl -fsSL https://composer.github.io/installer.sig)
/usr/bin/php7.0 -r 'if(hash_file("sha384","composer-setup.php")!==$argv[1]){fwrite(STDERR,"Installer checksum mismatch\n");exit(1);}' "$expected"
/usr/bin/php7.0 composer-setup.php --version=1.10.27 --install-dir=/opt/jingfaka/bin --filename=composer-1.10.27.phar
sha256sum /opt/jingfaka/bin/composer-1.10.27.phar
cd /srv/jingfaka/current
COMPOSER_ALLOW_SUPERUSER=1 /usr/bin/php7.0 /opt/jingfaka/bin/composer-1.10.27.phar install --no-dev --no-plugins --no-scripts --no-interaction --prefer-dist --no-progress
/usr/bin/php7.0 /opt/jingfaka/bin/composer-1.10.27.phar --no-plugins check-platform-reqs --no-dev
# Composer-generated files stay read-only to the application account.
chgrp -R jingfaka vendor
find vendor -type d -exec chmod 0750 {} +
find vendor -type f -exec chmod 0640 {} +
