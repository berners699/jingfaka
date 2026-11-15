#!/usr/bin/env python3
"""Provision only Jingfaka-owned paths and units; no other project is managed."""
import argparse, grp, hashlib, json, os, pwd, secrets, shutil, subprocess, tarfile
from pathlib import Path
p=argparse.ArgumentParser();p.add_argument('--archive',required=True);p.add_argument('--sha256',required=True);p.add_argument('--release',required=True);args=p.parse_args()
assert os.geteuid()==0
assert args.release.startswith('jingfaka-') and '/' not in args.release
archive=Path(args.archive);assert hashlib.sha256(archive.read_bytes()).hexdigest()==args.sha256

def run(*cmd):subprocess.check_call(list(cmd))
def user(name):
    try:return pwd.getpwnam(name)
    except KeyError:
        run('useradd','--system','--user-group','--no-create-home','--home-dir','/nonexistent','--shell','/usr/sbin/nologin',name)
        return pwd.getpwnam(name)
app=user('jingfaka');dbuser=user('jingfaka-db')
def directory(path,owner=0,group=0,mode=0o750):
    q=Path(path);q.mkdir(parents=True,exist_ok=True);os.chown(q,owner,group);q.chmod(mode);return q

directory('/etc/jingfaka',mode=0o755)
directory('/srv/jingfaka',group=app.pw_gid)
directory('/srv/jingfaka/releases',group=app.pw_gid)
directory('/var/lib/jingfaka',owner=app.pw_uid,group=app.pw_gid)
for name in ['runtime','sessions','tmp','upload','backup','nginx/client','nginx/fastcgi','nginx/proxy','nginx/uwsgi','nginx/scgi']:
    directory('/var/lib/jingfaka/'+name,app.pw_uid,app.pw_gid)
directory('/var/log/jingfaka',app.pw_uid,app.pw_gid)
directory('/var/lib/jingfaka-db',dbuser.pw_uid,dbuser.pw_gid,0o700)
directory('/var/log/jingfaka-db',dbuser.pw_uid,dbuser.pw_gid,0o700)
directory('/opt/jingfaka/bin',mode=0o755)
release=Path('/srv/jingfaka/releases')/args.release
if not release.exists():
    release.mkdir(mode=0o750)
    with tarfile.open(archive) as tar:
        for member in tar.getmembers():
            assert not member.name.startswith('/') and '..' not in Path(member.name).parts and member.isfile(), 'Unsafe release archive member'
        tar.extractall(release)
    for f in [release,*release.rglob('*')]:
        os.chown(f,0,app.pw_gid);f.chmod(0o750 if f.is_dir() else 0o640)
for rel,target in [('runtime','/var/lib/jingfaka/runtime'),('backup','/var/lib/jingfaka/backup'),('public/static/upload','/var/lib/jingfaka/upload')]:
    link=release/rel
    if link.is_symlink():assert str(link.readlink())==target
    else:
        if link.exists():link.rename(link.with_name(link.name+'.distribution'))
        link.parent.mkdir(parents=True,exist_ok=True);link.symlink_to(target,target_is_directory=True)
current=Path('/srv/jingfaka/current')
if current.is_symlink():assert current.resolve()==release
else:
    assert not current.exists();current.symlink_to(release,target_is_directory=True)
private=Path('/etc/jingfaka/credentials.json')
if not private.exists():
    private.write_text(json.dumps({'db_user':'jingfaka','db_password':secrets.token_hex(24),'admin_user':'admin','admin_password':secrets.token_urlsafe(24),'cloud_key':secrets.token_hex(16)},indent=2)+'\n');private.chmod(0o600)
creds=json.loads(private.read_text())
config={'type':'mysql','hostname':'127.0.0.1','database':'jingfaka','username':creds['db_user'],'password':creds['db_password'],'hostport':'13307','charset':'utf8','prefix':'','debug':False,'deploy':0,'rw_separate':False,'fields_strict':True,'resultset_type':'array','auto_timestamp':False,'datetime_format':'Y-m-d H:i:s'}
def php_array(data):
    def val(v):
        if isinstance(v,bool):return 'true' if v else 'false'
        if isinstance(v,int):return str(v)
        return "'"+str(v).replace('\\','\\\\').replace("'","\\'")+"'"
    return '<?php\nreturn [\n'+''.join('    '+val(k)+' => '+val(v)+',\n' for k,v in data.items())+'];\n'
for name,content in [('database.php',php_array(config)),('cloud.php',php_array({'api_url':'https://www.jingfaka.com','platform_url':'https://www.jingfaka.com','system_dir':'upgrade','file_dir':'file','cloudkey':creds['cloud_key']}))]:
    f=Path('/etc/jingfaka')/name;f.write_text(content);os.chown(f,0,app.pw_gid);f.chmod(0o640)
source=Path(__file__).resolve().parent/'config'
for name,group in [('database.cnf',dbuser.pw_gid),('php-fpm.conf',app.pw_gid)]:
    dest=Path('/etc/jingfaka')/name;shutil.copy2(source/name,dest);os.chown(dest,0,group);dest.chmod(0o640)
directory('/etc/jingfaka/nginx',group=app.pw_gid)
for sourcefile,destname in [(source/'nginx.conf','nginx.conf'),(Path('/www/server/nginx/conf/mime.types'),'mime.types'),(Path('/www/server/nginx/conf/fastcgi_params'),'fastcgi_params')]:
    dest=Path('/etc/jingfaka/nginx')/destname;shutil.copy2(sourcefile,dest);os.chown(dest,0,app.pw_gid);dest.chmod(0o640)
shutil.copy2('/www/server/nginx/sbin/nginx','/opt/jingfaka/bin/nginx')
shutil.copytree('/www/server/nginx/lib/lua','/opt/jingfaka/nginx-lua',dirs_exist_ok=True)
for name in ['jingfaka-db.service','jingfaka-php.service','jingfaka-web.service']:
    shutil.copy2(source/name,Path('/etc/systemd/system')/name)
run('systemctl','daemon-reload')
if not Path('/var/lib/jingfaka-db/mysql').exists():
    run('mariadb-install-db','--no-defaults','--basedir=/usr','--datadir=/var/lib/jingfaka-db','--user=jingfaka-db','--auth-root-authentication-method=socket','--skip-test-db')
run('systemctl','enable','--now','jingfaka-db.service')
print('Provisioned dedicated users, release, configuration and native database. Credentials saved root-only; no secret values printed.')
