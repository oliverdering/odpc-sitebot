"""Update only TellerFair application files. Verify and roll back on failure."""
import base64, hashlib, hmac, json, os, stat, time, urllib.parse
from pathlib import Path
from urllib.request import Request,urlopen
from urllib.error import HTTPError
import paramiko
HERE=Path(__file__).parent
ROOT='/clickandbuilds/Dering/tellerfair'
URL='https://odpc.de/tellerfair/'
FILES=('inspect.php','app.js','index.html','datenschutz.html','locations-de.json.gz')
def get(path):
    try:
        with urlopen(Request(URL+path,headers={'User-Agent':'TellerFair-release-QA','Cache-Control':'no-cache'}),timeout=35) as r:return r.read()
    except HTTPError as e:
        print('HTTP',e.code,e.read(300).decode('utf-8','replace'),flush=True);raise
def api(url):
    return json.loads(get('inspect.php?'+urllib.parse.urlencode({'kind':'menu','url':url})))
def qa():
    page=get('?qa='+str(time.time_ns()))
    assert b'app.js?v=20261229-16' in page
    assert b'id="perspectives"' in page and page.index(b'id="perspectives"') < page.index(b'id="quickCheck"')
    assert b'data-mode="guest"' in page and b'data-mode="business"' in page
    assert b'function startMenuSearch' in get('app.js?v=20261229-16')
    assert b'function guestAssessment' in get('app.js?v=20261229-16')
    assert b'function quickProgressMenu' in get('app.js?v=20261229-16')
    assert b'function sameRestaurantWebsite' in get('app.js?v=20261229-16') and b'id="quickFallback"' in page
    assert b'const quickMenus=' in get('app.js?v=20261229-16')
    assert b'function quickOpenMap' in get('app.js?v=20261229-16')
    assert b'OpenStreetMap' in get('datenschutz.html')
    assert hashlib.sha256(get('locations-de.json.gz?v=20261229-16')).digest()==hashlib.sha256((HERE/'locations-de.json.gz').read_bytes()).digest()
    assert hashlib.sha256(get('app.js?v=20261229-16')).digest()==hashlib.sha256((HERE/'app.js').read_bytes()).digest()
    directory=json.loads(get('restaurants.json?v=20261229-16'))
    assert len(directory['restaurants'])>1000 and sum(bool(r['website']) for r in directory['restaurants'])>100
    assert any('Tante Lenchen' in r['name'] and 'tante-lenchen.odpc.de' in r['website'] for r in directory['restaurants'])
    assert len(directory['places'])>100 and sum(bool(r.get('coords')) for r in directory['restaurants'])>1000
    assert any(p[0]=='Polch' for p in directory['places'])
    page=get('?qa='+str(time.time_ns()))
    assert b'data-perspective="guest"' in page and b'id="nearbyRestaurants"' in page and b'data-business class="textlink"' in page and b'id="quickCheck"' in page and b'id="dishFilter"' in page
    print('PASS: restaurant directory, regional coordinates and guest/business separation',len(directory['restaurants']),flush=True)
    a=api('https://tante-lenchen.odpc.de/')
    assert any('speisekarte' in l['url'] for l in a['links']),a.get('error')
    b=api('https://tante-lenchen.odpc.de/speisekarte/')
    assert 'menuNote' in b and '€' in b['text'] and len(b['text'].splitlines())>=10, b.get('error')
    print('PASS: Tante Lenchen root, seasonal menu,',len(b['text'].splitlines()),'priced rows',flush=True)
    try:api('https://127.0.0.1/')
    except HTTPError as e:assert e.code==400
    else:raise RuntimeError('Private URL accepted')
    assert get('brand/tellerfair-logo.png').startswith(b'\x89PNG')
    assert get('vendor/ocr/tesseract-core-lstm.wasm').startswith(b'\x00asm')
    leev=api('https://www.leev-marie.de/')
    pdf=next(l['url'] for l in leev['links'] if '.pdf' in l['url'])
    assert get('inspect.php?'+urllib.parse.urlencode({'kind':'menu','url':pdf})).startswith(b'%PDF-')
    dalm=api('https://dalmacijapolch.wordpress.com/')
    assert any('drive.google.com/file/d/' in l['url'] for l in dalm['links'])
    print('PASS: Leev Marie actual menu PDF and Dalmacija official menu links',flush=True)
    print('PASS: public release and security check',flush=True)
def main():
    tr=paramiko.Transport(('home119567219.1and1-data.host',22));tr.start_client(timeout=25)
    try:
        fingerprint='SHA256:'+base64.b64encode(hashlib.sha256(tr.get_remote_server_key().asbytes()).digest()).decode().rstrip('=')
        if not hmac.compare_digest(fingerprint,'SHA256:1gx2w8Rtv3wCgi7Jh8myf/KVd72cRQbow03UP8P095Q'):raise RuntimeError('Host key mismatch')
        tr.auth_password('acc1461323326',os.environ['ODPC_SFTP_PASSWORD'])
        sftp=paramiko.SFTPClient.from_transport(tr)
        try:
            if not stat.S_ISDIR(sftp.lstat(ROOT).st_mode):raise RuntimeError('Invalid TellerFair root')
            backup=Path('tellerfair-rollback');backup.mkdir(exist_ok=True)
            old={};stages={};swapped=[]
            for name in FILES:
                try: st=sftp.lstat(ROOT+'/'+name)
                except FileNotFoundError:
                    if name not in ('restaurants.json','locations-de.json.gz'):raise
                    old[name]=None;continue
                if not stat.S_ISREG(st.st_mode):raise RuntimeError('Unexpected live file type')
                with sftp.open(ROOT+'/'+name,'rb') as f:old[name]=f.read()
                (backup/name).write_bytes(old[name])
            def upload(name,data):
                suffix=Path(name).suffix
                tmp=ROOT+'/.tf-'+os.environ['GITHUB_RUN_ID']+'-'+name
                with sftp.open(tmp,'wb') as f:f.write(data)
                with sftp.open(tmp,'rb') as f:assert hashlib.sha256(f.read()).digest()==hashlib.sha256(data).digest()
                sftp.chmod(tmp,0o644)
                return tmp
            def swap(tmp,name):
                dest=ROOT+'/'+name
                try:sftp.posix_rename(tmp,dest)
                except OSError:
                    # Fallback for SFTP servers without POSIX rename; old bytes retained.
                    try:sftp.remove(dest)
                    except FileNotFoundError:pass
                    sftp.rename(tmp,dest)
            try:
                for name in FILES:stages[name]=upload(name,(HERE/name).read_bytes())
                for name in FILES:
                    swapped.append(name)
                    swap(stages[name],name)
                for i in range(3):
                    try:qa();break
                    except Exception as e:
                        print('QA retry',type(e).__name__,str(e)[:160],flush=True)
                        if i==2:raise
                        time.sleep(3)
            except Exception:
                for name in reversed(swapped):
                    if old[name] is None:
                        try:sftp.remove(ROOT+'/'+name)
                        except FileNotFoundError:pass
                    else:
                        tmp=upload(name,old[name]);swap(tmp,name)
                raise
            finally:
                for tmp in stages.values():
                    try:sftp.remove(tmp)
                    except OSError:pass
        finally:sftp.close()
    finally:tr.close()
if __name__=='__main__':main()

