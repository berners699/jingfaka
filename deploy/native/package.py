#!/usr/bin/env python3
"""Create an isolated release copy; do not rewrite/delete workspace source files."""
import hashlib, io, json, tarfile
from datetime import datetime, timezone
from pathlib import Path
root = Path(__file__).resolve().parents[2]
release = 'jingfaka-' + datetime.now(timezone.utc).strftime('%Y%m%dT%H%M%SZ')
local = root / '.local'
local.mkdir(mode=0o700, exist_ok=True)
local.chmod(0o700)
private = local / 'native'
private.mkdir(mode=0o700, exist_ok=True)
private.chmod(0o700)
out = private / (release + '.tar.gz')
manifest = {'release': release, 'files': {}, 'overrides': []}
composer = json.loads((root/'composer.json').read_text())
composer['name'] = 'local/jingfaka'
composer['require-dev'] = {}
for package in json.loads((root/'composer.lock').read_text())['packages']:
    composer['require'][package['name']] = package['version']
overrides = {
    'composer.json': (json.dumps(composer, ensure_ascii=False, indent=2)+'\n').encode(),
    'application/database.php': b"<?php\nreturn require '/etc/jingfaka/database.php';\n",
    'application/extra/cloud.php': b"<?php\nreturn require '/etc/jingfaka/cloud.php';\n",
    'public/install/lock': b'Native deployment installation marker\n',
}
config=(root/'application/config.php').read_text().replace("'show_error_msg' => true", "'show_error_msg' => false").replace("'httponly' => ''", "'httponly' => true").replace("'default_timezone' => 'PRC'", "'default_timezone' => 'Asia/Shanghai'")
overrides['application/config.php'] = config.encode()
entries=[]
for name in ['application','extend','framework','vendor','public']:
    entries.extend(p for p in (root/name).rglob('*') if p.is_file() and p.name!='.DS_Store')
entries.extend(root/p for p in ['think','composer.json','composer.lock','LICENSE'])
with tarfile.open(out,'w:gz') as tar:
    seen=set()
    for p in entries:
        rel=p.relative_to(root).as_posix();data=overrides.get(rel,p.read_bytes());seen.add(rel)
        info=tarfile.TarInfo(rel);info.size=len(data);info.mode=0o644;info.mtime=int(datetime.now(timezone.utc).timestamp());tar.addfile(info,io.BytesIO(data))
        manifest['files'][rel]=hashlib.sha256(data).hexdigest()
    for rel,data in overrides.items():
        if rel in seen:continue
        info=tarfile.TarInfo(rel);info.size=len(data);info.mode=0o644;tar.addfile(info,io.BytesIO(data));manifest['files'][rel]=hashlib.sha256(data).hexdigest()
manifest['overrides']=list(overrides)
manifest['archive_sha256']=hashlib.sha256(out.read_bytes()).hexdigest()
(root/'.local/native/release.json').write_text(json.dumps(manifest,ensure_ascii=False,indent=2))
(root/'docs/deployment/177.2.18.123-native/evidence/08-release-summary.json').write_text(json.dumps({k:v for k,v in manifest.items() if k!='files'} | {'file_count':len(manifest['files'])},ensure_ascii=False,indent=2)+'\n')
print(out)
print('files:',len(manifest['files']),'bytes:',out.stat().st_size,'sha256:',manifest['archive_sha256'])
