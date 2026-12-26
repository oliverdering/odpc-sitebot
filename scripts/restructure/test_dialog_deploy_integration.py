"""Exercise the actual uploader with an in-memory SFTP and synthetic baseline."""
import base64,hashlib,io,os,runpy,stat,sys,tempfile,types,unittest
from pathlib import Path
from unittest.mock import patch
from dialog_release_guard import TARGETS
ROOT=Path(__file__).resolve().parents[2]
PREFIX='/ai-odpc/wp-content/mu-plugins/'
class MemorySFTP:
    def __init__(self):self.data={PREFIX+k:('original '+k).encode() for k in TARGETS};self.puts=[];self.symlink_assets=False
    def stat(self,p):return self.lstat(p)
    def lstat(self,p):return types.SimpleNamespace(st_mode=(stat.S_IFLNK if self.symlink_assets else stat.S_IFDIR) if p.endswith('/odpc-monkey-experience') else (stat.S_IFDIR if p.endswith('/mu-plugins') else stat.S_IFREG),st_size=len(self.data.get(p,b'')))
    def open(self,p,mode):
        if mode=='rb':return io.BytesIO(self.data[p])
        fs=self
        class Writer(io.BytesIO):
            def close(self):fs.data[p]=self.getvalue();super().close()
        return Writer()
    def put(self,local,remote,confirm=True):self.puts.append(remote);self.data[remote]=Path(local).read_bytes()
    def posix_rename(self,a,b):self.data[b]=self.data.pop(a)
    def remove(self,p):
        if p not in self.data:raise FileNotFoundError(p)
        del self.data[p]
class DeploymentIntegration(unittest.TestCase):
    def invoke(self,fs,stale=False,preflight=False,verify_clear=False,fail_acceptance=False,verify_modal=False):
        class Transport:
            def __init__(self,*a):pass
            def start_client(self,**k):pass
            def get_remote_server_key(self):return types.SimpleNamespace(asbytes=lambda:b'synthetic key')
            def auth_password(self,*a):pass
            def close(self):pass
        fake=types.SimpleNamespace(Transport=Transport,SFTPClient=types.SimpleNamespace(from_transport=lambda t:fs))
        with patch.dict(sys.modules,{'paramiko':fake}),patch.object(sys,'argv',['deploy.py','--dialog-only']+(['--preflight'] if preflight else [])+(['--verify-clear-details'] if verify_clear else [])+(['--verify-modal-scroll'] if verify_modal else [])):ns=runpy.run_path(str(ROOT/'scripts/restructure/deploy.py'))
        g=ns['main'].__globals__;g['PIN']='SHA256:'+base64.b64encode(hashlib.sha256(b'synthetic key').digest()).decode().rstrip('=')
        g['SOURCE']=ROOT/'site-deploy/ai.odpc.de';g['FILES']={k:g['SOURCE']/('experience/'+k.split('/')[-1] if '/' in k else k) for k in TARGETS};g['BASELINES']={k:hashlib.sha256(('original '+k).encode()).hexdigest() for k in TARGETS}
        script=(g['SOURCE']/'odpc-monkey-voice-interview.php').read_text().split('<script>',1)[1].split('</script>',1)[0].strip()
        def get(url):
            if '/odpc-monkey-experience/' in url:
                name=url.split('/odpc-monkey-experience/')[1].split('?')[0];return 200,(g['SOURCE']/'experience'/name).read_bytes()
            version=__import__('re').search(r'data-version="([^"]+)"',(g['SOURCE']/'odpc-monkey-voice-interview.php').read_text()).group(1)
            body='hm-experience-page data-version="'+version+'" data-faq-version="2026-10-30" hm-guide-help '+script
            return 200,(b'stale canonical' if stale and '?' not in url else body.encode())
        g['get']=get
        cwd=Path.cwd()
        try:
            with tempfile.TemporaryDirectory() as temp,patch.dict(os.environ,{'ODPC_SFTP_PASSWORD':'synthetic-only'}),patch.object(g['subprocess'],'run') as command:
                if fail_acceptance:
                    def run(args,**kwargs):
                        if args[0]=='node':raise RuntimeError('Synthetic live acceptance failure')
                    command.side_effect=run
                os.chdir(temp);g['main']()
                if preflight:return __import__('json').loads(Path('helpermonkey-release-result.json').read_text())
        finally:os.chdir(cwd)
    def test_failed_modal_acceptance_restores_exact_backup(self):
        fs=MemorySFTP();old=dict(fs.data)
        with self.assertRaises(RuntimeError):self.invoke(fs,verify_modal=True,fail_acceptance=True)
        self.assertEqual(fs.data,old)
    def test_failed_live_acceptance_restores_exact_backup(self):
        fs=MemorySFTP();old=dict(fs.data)
        with self.assertRaises(RuntimeError):self.invoke(fs,verify_clear=True,fail_acceptance=True)
        self.assertEqual(fs.data,old)
    def test_readonly_success_never_uploads_or_renames(self):
        fs=MemorySFTP();old=dict(fs.data);plan=self.invoke(fs,preflight=True)
        self.assertEqual(fs.puts,[]);self.assertEqual(fs.data,old);self.assertTrue(plan['matches_reviewed_baseline']);self.assertEqual(plan['remote_writes'],0)
    def test_readonly_mismatch_still_never_mutates_remote(self):
        fs=MemorySFTP();fs.data[PREFIX+next(iter(TARGETS))]=b'changed';old=dict(fs.data)
        with self.assertRaises(RuntimeError):self.invoke(fs,preflight=True)
        self.assertEqual(fs.data,old);self.assertEqual(fs.puts,[])
    def test_drift_in_one_file_prevents_all_remote_writes(self):
        fs=MemorySFTP();fs.data[PREFIX+next(iter(TARGETS))]=b'concurrent publisher'
        with self.assertRaises(ValueError):self.invoke(fs)
        self.assertEqual(fs.puts,[])
    def test_symlink_asset_directory_prevents_all_remote_writes(self):
        fs=MemorySFTP();fs.symlink_assets=True
        with self.assertRaises(RuntimeError):self.invoke(fs)
        self.assertEqual(fs.puts,[])
    def test_success_uploads_exactly_three_dialog_files(self):
        fs=MemorySFTP();self.invoke(fs)
        self.assertEqual(set(fs.puts),{PREFIX+k+'.uploading' for k in TARGETS})
    def test_stale_canonical_page_rolls_back_exact_previous_bytes(self):
        fs=MemorySFTP();previous=dict(fs.data)
        with self.assertRaises(RuntimeError):self.invoke(fs,stale=True)
        self.assertEqual(fs.data,previous)
if __name__=='__main__':unittest.main()
