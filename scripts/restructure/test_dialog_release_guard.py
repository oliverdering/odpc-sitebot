import hashlib,io,json,stat,unittest
from types import SimpleNamespace
from dialog_release_guard import TARGETS,options,manifest,preflight,verify
class Files:
    def __init__(self):self.data={k:k.encode() for k in TARGETS};self.mode=stat.S_IFREG;self.opens=[]
    def lstat(self,path):return SimpleNamespace(st_mode=self.mode,st_size=len(self.data[path]))
    def open(self,path,mode):
        if mode!='rb':raise AssertionError('Preflight attempted a mutation')
        self.opens.append(path);return io.BytesIO(self.data[path])
class GuardTests(unittest.TestCase):
    def setUp(self):
        self.fs=Files();self.hashes={k:hashlib.sha256(v).hexdigest() for k,v in self.fs.data.items()};self.files={k:k for k in TARGETS}|{'experience.css':'style','odpc-monkey-offers.php':'premium'}
    def test_exact_three_targets_only(self):
        files,h=manifest(self.files,json.dumps(self.hashes));self.assertEqual(set(files),TARGETS);self.assertEqual(h,self.hashes)
    def test_drift_in_any_member_rejects_complete_preflight(self):
        for k in TARGETS:
            fs=Files();fs.data[k]=b'changed by another publisher'
            with self.subTest(k=k),self.assertRaises(ValueError):preflight(fs,{p:p for p in TARGETS},self.hashes)
    def test_read_only_preflight_preserves_exact_backup_bytes(self):
        self.assertEqual(preflight(self.fs,{p:p for p in TARGETS},self.hashes),self.fs.data)
    def test_missing_target_rejected(self):
        del self.fs.data[next(iter(TARGETS))]
        with self.assertRaises(KeyError):preflight(self.fs,{p:p for p in TARGETS},self.hashes)
    def test_symlink_rejected(self):
        self.fs.mode=stat.S_IFLNK
        with self.assertRaises(ValueError):preflight(self.fs,{p:p for p in TARGETS},self.hashes)
    def test_missing_extra_and_malformed_baselines_rejected(self):
        for h in [{},self.hashes|{'other.php':'0'*64},{k:'x' for k in TARGETS}]:
            with self.subTest(h=h),self.assertRaises(ValueError):manifest(self.files,json.dumps(h))
    def test_typo_and_other_site_rejected(self):
        for args in [['--dialog-onl'],['--dialog-only','--include-odpc-offers']]:
            with self.assertRaises(ValueError):options(args)
        self.assertEqual(options(['--dialog-only']),(True,True));self.assertEqual(options([]),(False,True))
    def test_changed_bytes_cannot_pass_final_pre_rename_check(self):
        with self.assertRaises(ValueError):verify(b'late concurrent change',next(iter(self.hashes.values())))
if __name__=='__main__':unittest.main()
