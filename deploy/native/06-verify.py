#!/usr/bin/env python3
"""Non-mutating HTTP/native-service verification, run on the target host."""
import json, subprocess, urllib.request, urllib.error
checks=[]
for label,path,expected in [('home','/',200),('admin','/admin',200),('merchant-login','/login',200),('captcha','/admin/login/verifycode',200),('static','/static/plugs/jquery/jquery.min.js',200),('installer','/install/index.php',404),('arbitrary-php','/install/step_1.php',404),('hidden-file','/.env',403),('non-public-source','/application/database.php',404)]:
    try:
        r=urllib.request.urlopen('http://127.0.0.1:18080'+path,timeout=30);body=r.read();code=r.status;mime=r.headers.get('content-type','')
    except urllib.error.HTTPError as e:body=e.read();code=e.code;mime=e.headers.get('content-type','')
    item={'check':label,'status':code,'expected':expected,'content_type':mime,'bytes':len(body),'pass':code==expected}
    if label=='captcha':item['pass']=item['pass'] and mime.startswith('image/png')
    checks.append(item)
print(json.dumps(checks,indent=2,ensure_ascii=False))
assert all(c['pass'] for c in checks),'HTTP verification failed'
for unit in ['jingfaka-db','jingfaka-php','jingfaka-web']:
    subprocess.check_call(['systemctl','is-active',unit])
    subprocess.check_call(['systemctl','is-enabled',unit])
print('Native service and HTTP checks passed.')
