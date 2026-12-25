import io,re,sys,requests
from PIL import Image
B='http://127.0.0.1:9410';A=B+'/wp-admin/admin-ajax.php'
def ok(n,c,x=''): print(('PASS ' if c else 'FAIL ')+n,x if not c else '')
def photo(w=900,h=1200,fmt='JPEG',c=(230,150,170)):
    im=Image.new('RGB',(w,h),c);b=io.BytesIO();ex=Image.Exif();ex[0x010F]='SecretCam';ex[0x8825]={1:'N',2:(51.0,30.0,0.0)}
    im.save(b,fmt,**({'exif':ex} if fmt=='JPEG' else {}));return b.getvalue()
def share(data=None,name='a.jpg',**o):
    d=dict(action='np_look_share',np_ok='1',np_elapsed='5000',np_part='feet',np_name='Mia <b>x</b>',np_caption='Pink tips http://spam.com/x');d.update(o);d={k:v for k,v in d.items() if v is not None}
    return requests.post(A,data=d,files={'np_photo':(name,photo() if data is None else data)},timeout=60)
def ls(**q): return requests.get(A,params=dict(action='np_looks',**q),timeout=60).json()
n0=len(ls()['data']['items'])
ok('no consent refused',share(np_ok=None).status_code==400)
ok('honeypot refused',share(np_website='x').status_code==400)
ok('php as jpg refused',share(b'<?php echo 1;').status_code==400)
ok('gif refused',share(photo(fmt='GIF'),'a.gif').status_code==400)
ok('tiny refused',share(photo(100,100)).status_code==400)
r=share(photo()+b'<?php evil();'); j=r.json(); ok('good photo accepted',j.get('success'),r.text[:300])
rid,tok=re.search(r'#remove=(\d+)\.(\w+)',j['data']['remove']).groups()
ok('pending not listed',len(ls()['data']['items'])==n0); ok('pending not readable by id',not ls(id=rid)['success'])
s=requests.Session();s.get(B+'/wp-login.php');s.post(B+'/wp-login.php',data=dict(log='admin',pwd='password',testcookie='1'))
h=s.get(B+'/wp-admin/edit.php?post_type=np_look').text
m=re.search(r'href="([^"]*action=np_look_ok[^"]*id=%s[^"]*)"'%rid,h); ok('admin list has Approve',m,h[:200])
ok('guest cannot approve',not ls(id=rid)['success'] and requests.get(m[1].replace('&amp;','&').replace('&#038;','&')).status_code!=500 and not ls(id=rid)['success'])
s.get(m[1].replace('&amp;','&').replace('&#038;','&')); d=ls(id=rid); ok('approved look public',d['success'],d)
d=d['data'];ok('caption cleaned','http' not in d['caption'] and '<' not in d['name'],d)
raw=requests.get(d['full']).content;ok('metadata and payload stripped',b'SecretCam' not in raw and b'evil' not in raw and not Image.open(io.BytesIO(raw)).getexif())
ok('feet filter',any(str(i['id'])==rid for i in ls(part='feet')['data']['items']) and not any(str(i['id'])==rid for i in ls(part='hands')['data']['items']))
ok('page shows it',d['src'] in requests.get(B+'/gallery/').text)
for _ in range(3): requests.post(A,data=dict(action='np_look_report',id=rid))
ok('one visitor cannot hide a look',ls(id=rid)['success'])
ok('wrong remove token',requests.post(A,data=dict(action='np_look_remove',id=rid,token='x')).status_code==404 and ls(id=rid)['success'])
ok('own remove works',requests.post(A,data=dict(action='np_look_remove',id=rid,token=tok)).json()['success'] and not ls(id=rid)['success'])
ok('file deleted',requests.get(d['full']).status_code==404)
c=[share().status_code for _ in range(6)];ok('limit after 6 per hour',c==[200]*5+[429],c)
