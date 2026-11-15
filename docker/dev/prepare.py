#!/usr/bin/env python3
"""Prepare private local settings without replacing existing credentials."""
from pathlib import Path
import secrets

root = Path(__file__).resolve().parents[2]
local = root / '.local'
local.mkdir(exist_ok=True)
local.chmod(0o700)
env = local / 'dev.env'
if not env.exists():
    values = {
        'MYSQL_DATABASE': 'jingfaka_dev',
        'MYSQL_USER': 'jingfaka_dev',
        'MYSQL_PASSWORD': secrets.token_urlsafe(24),
        'MYSQL_ROOT_PASSWORD': secrets.token_urlsafe(32),
        'DEV_ADMIN_PASSWORD': secrets.token_urlsafe(16),
        'DEV_CLOUD_KEY': secrets.token_hex(16),
    }
    env.write_text(''.join(key + '=' + value + '\n' for key, value in values.items()))
    env.chmod(0o600)
cloud = local / 'cloud.php'
if not cloud.exists():
    cloud.write_text("<?php\nreturn ['api_url'=>'http://www.jingfaka.com', 'platform_url'=>'http://www.jingfaka.com', 'system_dir'=>'upgrade', 'file_dir'=>'file', 'cloudkey'=>getenv('DEV_CLOUD_KEY')];\n")
    cloud.chmod(0o644)
install = local / 'install'
install.mkdir(exist_ok=True)
lock = install / 'lock'
if not lock.exists():
    lock.write_text('Local Docker installation marker\n')
print('Local credentials and installation marker ready; existing values preserved.')
