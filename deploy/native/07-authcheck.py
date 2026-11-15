#!/usr/bin/env python3
"""Manual CAPTCHA assisted smoke test against the newly deployed local admin."""
import http.cookiejar, json, os, sys, urllib.request, urllib.parse
from pathlib import Path
assert os.geteuid()==0
private=Path('/opt/jingfaka/private-check');private.mkdir(mode=0o700,exist_ok=True)
jar=http.cookiejar.LWPCookieJar(str(private/'cookies.txt'))
base='http://127.0.0.1:18080'
if sys.argv[1]=='prepare':
    opener=urllib.request.build_opener(urllib.request.HTTPCookieProcessor(jar))
    opener.open(base+'/admin',timeout=30).read()
    image=opener.open(base+'/admin/login/verifycode',timeout=30).read()
    (private/'captcha.png').write_bytes(image);jar.save(ignore_discard=True)
    (private/'cookies.txt').chmod(0o600)
    print('CAPTCHA saved to private server path; no credentials printed.')
else:
    assert sys.argv[1]=='submit' and len(sys.argv)==3
    jar.load(ignore_discard=True)
    opener=urllib.request.build_opener(urllib.request.HTTPCookieProcessor(jar))
    secret=json.loads(Path('/etc/jingfaka/credentials.json').read_text())
    data=urllib.parse.urlencode({'username':secret['admin_user'],'password':secret['admin_password'],'code':sys.argv[2]}).encode()
    request=urllib.request.Request(base+'/admin/login.html',data=data,headers={'X-Requested-With':'XMLHttpRequest'})
    response=json.loads(opener.open(request,timeout=30).read())
    print(json.dumps({k:response.get(k) for k in ['code','msg','url']},ensure_ascii=False))
    assert response.get('code')==1,'Admin authentication did not succeed'
    r=opener.open(base+'/admin',timeout=30);body=r.read()
    print('Authenticated admin page:',r.status,'bytes:',len(body))
    assert r.status==200 and len(body)>1000
    opener.open(base+'/admin/login/out',timeout=30).read()
    print('Logged out verification session.')
