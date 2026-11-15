#!/usr/bin/env python3
import json, os, subprocess, time
from pathlib import Path
assert os.geteuid()==0
client=['/usr/bin/mariadb','--no-defaults','--socket=/run/jingfaka-db/mysql.sock','--user=root','--batch','--skip-column-names']
for attempt in range(45):
    r=subprocess.run(client,input=b'SELECT 1;',capture_output=True)
    if r.returncode==0:break
    time.sleep(1)
else:raise RuntimeError('Dedicated database not ready; inspect jingfaka-db journal')
secrets=json.loads(Path('/etc/jingfaka/credentials.json').read_text())
# Generated passwords are hexadecimal; no SQL escaping ambiguity or shell interpolation.
assert all(c in '0123456789abcdef' for c in secrets['db_password'])
sql="CREATE DATABASE IF NOT EXISTS jingfaka CHARACTER SET utf8 COLLATE utf8_general_ci;\nCREATE USER IF NOT EXISTS 'jingfaka'@'127.0.0.1' IDENTIFIED BY '"+secrets['db_password']+"';\nGRANT ALL PRIVILEGES ON jingfaka.* TO 'jingfaka'@'127.0.0.1';\n"
r=subprocess.run(client,input=sql.encode(),capture_output=True)
if r.returncode:
    Path('/etc/jingfaka/database-initialize-error.log').write_bytes(r.stderr)
    Path('/etc/jingfaka/database-initialize-error.log').chmod(0o600)
    raise RuntimeError('Database identity initialization failed; private diagnostic saved server-side')
subprocess.check_call(['/usr/bin/php7.0',str(Path(__file__).resolve().parent/'init-db.php')])
runtime_sql = b"REVOKE ALL PRIVILEGES ON jingfaka.* FROM 'jingfaka'@'127.0.0.1'; GRANT SELECT,INSERT,UPDATE,DELETE ON jingfaka.* TO 'jingfaka'@'127.0.0.1';"
r=subprocess.run(client,input=runtime_sql,capture_output=True)
if r.returncode:raise RuntimeError('Runtime database privilege restriction failed')
subprocess.check_call(['systemctl','enable','--now','jingfaka-php.service'])
subprocess.check_call(['systemctl','enable','--now','jingfaka-web.service'])
print('Native database initialized and dedicated PHP/Nginx services enabled.')
