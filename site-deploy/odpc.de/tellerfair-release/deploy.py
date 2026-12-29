"""Deploy TellerFair with staged verification and rollback; no WordPress files are touched."""
import base64, hashlib, hmac, io, json, os, re, stat, time, urllib.parse, zipfile
from pathlib import Path
from urllib.request import Request, urlopen
from urllib.error import HTTPError
import paramiko
HERE=Path(__file__).parent
URL='https://odpc.de/tellerfair/'
ROOT='/clickandbuilds/Dering'
TARGET=ROOT+'/tellerfair'
STAGE=ROOT+'/tellerfair-stage-'+os.environ.get('GITHUB_RUN_ID','local')
def get(url,timeout=25):
    with urlopen(Request(url,headers={'User-Agent':'ODPC-TellerFair-Deploy-QA','Cache-Control':'no-cache'}),timeout=timeout) as r:
        return r.read()
def check_absent():
    try: get(URL+'?preflight='+str(time.time_ns()))
    except HTTPError as e:
        if e.code==404:return
        raise
    raise RuntimeError('Existing public TellerFair URL; refusing overwrite')
def prepare():
    manifest=json.loads((HERE/'manifest.json').read_text())
    archive=b''.join(p.read_bytes() for p in sorted((HERE/'assets').glob('part-*')))
    if hashlib.sha256(archive).hexdigest()!='0faa33b0a7e8b2db92a0671353374b688aa741341f0f9d3e19c5d9efa3436834':
        raise RuntimeError('Archive SHA256 mismatch')
    with zipfile.ZipFile(io.BytesIO(archive)) as z:
        if set(z.namelist())!=set(manifest):raise RuntimeError('Asset inventory mismatch')
        assets={name:z.read(name) for name in manifest}
    for path,data in assets.items():
        p=Path(path)
        if p.is_absolute() or '..' in p.parts or hashlib.sha256(data).hexdigest()!=manifest[path]:
            raise RuntimeError('Asset integrity mismatch: '+path)
    print('Verified',len(assets),'assets against reviewed SHA256 manifest',flush=True)
    assets['index.html']=assets.pop('tellerfair.html').replace(b'src="/brand/',b'src="brand/')
    assets['app.js']=assets['app.js'].replace(b"fetch('/api/inspect?kind=",b"fetch('inspect.php?kind=")
    privacy=assets['datenschutz.html'].decode()
    privacy=privacy.replace('href="/"','href="./"').replace('src="/brand/','src="brand/')
    privacy=re.sub(r'<h2>Bereitstellung und Hosting</h2><p>.*?</p>', '<h2>Bereitstellung und Hosting</h2><p>TellerFair wird auf odpc.de über IONOS bereitgestellt. Beim Seitenaufruf werden technisch notwendige Verbindungsdaten verarbeitet. Rechtsgrundlage ist Art. 6 Abs. 1 lit. f DSGVO. Anbieterinformationen: <a href="https://www.ionos.de/terms-gtc/datenschutzerklaerung/">IONOS Datenschutz</a>. Die allgemeinen Hinweise auf <a href="https://odpc.de/datenschutz/">odpc.de</a> gelten ergänzend.</p>',privacy,count=1)
    assets['datenschutz.html']=privacy.encode()
    assets['inspect.php']=(HERE/'inspect.php').read_bytes()
    assets['.htaccess']=b'DirectoryIndex index.html\nAddType application/wasm .wasm\nAddType text/javascript .mjs\n'
    return assets
def remove_tree(sftp,path):
    for entry in sftp.listdir_attr(path):
        dest=path+'/'+entry.filename
        if stat.S_ISDIR(entry.st_mode):remove_tree(sftp,dest)
        else:sftp.remove(dest)
    sftp.rmdir(path)
def verify():
    page=get(URL+'?qa='+str(time.time_ns()))
    assert b'TellerFair' in page and b'Verschnitt' in page
    assert b"fetch('inspect.php?kind=" in get(URL+'app.js')
    assert get(URL+'brand/tellerfair-logo.png').startswith(b'\x89PNG')
    assert get(URL+'vendor/ocr/tesseract-core-lstm.wasm').startswith(b'\x00asm')
    assert b'IonOS'.lower() in get(URL+'datenschutz.html').lower()
    query=urllib.parse.urlencode({'kind':'menu','url':'https://www.artuso.de/speisekarte/'})
    data=json.loads(get(URL+'inspect.php?'+query,40))
    assert 'text' in data and ('€' in data['text'] or 'EUR' in data['text']), 'Live menu lookup returned no prices'
    print('PASS: live menu fetch, native assets, logo, OCR, privacy, '+URL,flush=True)
def main():
    assets=prepare()
    tr=paramiko.Transport(('home119567219.1and1-data.host',22));tr.start_client(timeout=25)
    try:
        fingerprint='SHA256:'+base64.b64encode(hashlib.sha256(tr.get_remote_server_key().asbytes()).digest()).decode().rstrip('=')
        if not hmac.compare_digest(fingerprint,'SHA256:1gx2w8Rtv3wCgi7Jh8myf/KVd72cRQbow03UP8P095Q'):raise RuntimeError('Host key mismatch')
        tr.auth_password('acc1461323326',os.environ['ODPC_SFTP_PASSWORD'])
        sftp=paramiko.SFTPClient.from_transport(tr)
        try:
            for path in ('wp-admin','wp-content','wp-includes'):
                if not stat.S_ISDIR(sftp.stat(ROOT+'/'+path).st_mode):raise RuntimeError('Invalid WordPress root')
            backup=ROOT+'/tellerfair-backup-'+os.environ.get('GITHUB_RUN_ID',str(time.time_ns()))
            existing=False
            try:
                existing=stat.S_ISDIR(sftp.lstat(TARGET).st_mode)
                if not existing:raise RuntimeError('Target is not a real directory')
            except FileNotFoundError:pass
            for path in (STAGE,backup):
                try:sftp.lstat(path)
                except FileNotFoundError:pass
                else:raise RuntimeError('Target exists; refusing overwrite')
            sftp.mkdir(STAGE,0o755)
            active=STAGE
            backed_up=False
            try:
                dirs=set()
                for path,data in sorted(assets.items()):
                    for parent in reversed(Path(path).parents):
                        if str(parent)=='.':continue
                        if str(parent) not in dirs:sftp.mkdir(STAGE+'/'+str(parent),0o755);dirs.add(str(parent))
                    remote=STAGE+'/'+path
                    with sftp.open(remote,'wb') as f:f.write(data)
                    sftp.chmod(remote,0o644)
                    with sftp.open(remote,'rb') as f:
                        if hashlib.sha256(f.read()).digest()!=hashlib.sha256(data).digest():raise RuntimeError('Upload checksum mismatch: '+path)
                if existing:
                    sftp.rename(TARGET,backup);backed_up=True
                sftp.rename(STAGE,TARGET);active=TARGET
                print('Published native directory, checking public endpoint',flush=True)
                for attempt in range(3):
                    try:verify();break
                    except Exception as e:
                        print('Public check:',type(e).__name__,str(e)[:160],flush=True)
                        if attempt==2:raise
                        time.sleep(4)
            except Exception:
                try:
                    remove_tree(sftp,active)
                finally:
                    if backed_up:sftp.rename(backup,TARGET)
                raise
        finally:sftp.close()
    finally:tr.close()
if __name__=='__main__':main()
