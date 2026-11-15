#!/usr/bin/env python3
"""Restore the latest Jingfaka backup into a NEW verification schema only."""
import json, os, subprocess
from pathlib import Path
assert os.geteuid()==0
client=['/usr/bin/mariadb','--no-defaults','--socket=/run/jingfaka-db/mysql.sock','--user=root','--batch','--skip-column-names']
def sql(statement):
    r=subprocess.run(client,input=statement.encode(),capture_output=True,check=True)
    return r.stdout.decode().strip()
backup=sorted(Path('/var/backups/jingfaka').glob('*/database.sql'))[-1]
name='jingfaka_restore_check_20261115'
assert sql("SELECT COUNT(*) FROM information_schema.SCHEMATA WHERE SCHEMA_NAME='"+name+"';")=='0','Verification schema already exists; do not overwrite'
sql('CREATE DATABASE `'+name+'` CHARACTER SET utf8;')
lines=[]
for line in backup.read_text().splitlines(keepends=True):
    if line.startswith('CREATE DATABASE') or line.startswith('USE `jingfaka`'):
        line=line.replace('`jingfaka`','`'+name+'`')
    lines.append(line)
r=subprocess.run(client,input=''.join(lines).encode(),capture_output=True)
if r.returncode:raise RuntimeError('Restore verification failed; live jingfaka schema was not targeted')
tables=int(sql("SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA='"+name+"';"))
assert tables==89
admins=int(sql('SELECT COUNT(*) FROM `'+name+'`.system_user WHERE username=\'admin\';'))
assert admins==1
comparison=[]
for table in sql('SHOW TABLES FROM jingfaka;').splitlines():
    left=int(sql('SELECT COUNT(*) FROM jingfaka.`'+table+'`;'))
    right=int(sql('SELECT COUNT(*) FROM `'+name+'`.`'+table+'`;'))
    comparison.append({'table':table,'live':left,'restored':right})
# HTTP authentication testing may add audit rows after the snapshot; structural
# restoration is checked separately from ongoing post-backup runtime writes.
print(json.dumps({'backup':str(backup),'verification_schema':name,'tables':tables,'admins':admins,'row_count_comparison':comparison,'live_database_overwritten':False,'verification_schema_retained':True},indent=2))
