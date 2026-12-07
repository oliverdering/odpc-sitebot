import hashlib
import unittest
from release_scope import VOICE_FILE, release_files, verify_voice_baseline
class ReleaseScopeTests(unittest.TestCase):
    def setUp(self):
        self.old = b'reviewed server module'
        self.sha = hashlib.sha256(self.old).hexdigest()
        self.files = {VOICE_FILE: 'voice.php', 'experience.css': 'style.css', 'odpc-dachseite/odpc-monkey-offers.php': 'offers.php'}
    def test_voice_release_contains_exactly_one_target(self):
        self.assertEqual(release_files(self.files, voice_only=True, ai_only=True, expected_sha=self.sha), {VOICE_FILE: 'voice.php'})
    def test_full_manifest_is_unchanged_and_not_aliased(self):
        result=release_files(self.files, voice_only=False, ai_only=False, expected_sha='')
        self.assertEqual(result,self.files);self.assertIsNot(result,self.files)
    def test_other_site_is_rejected(self):
        with self.assertRaises(ValueError): release_files(self.files, voice_only=True, ai_only=False, expected_sha=self.sha)
    def test_missing_or_malformed_baseline_is_rejected(self):
        for value in ['', 'unknown', self.sha.upper(), '0'*63]:
            with self.subTest(value=value), self.assertRaises(ValueError): release_files(self.files, voice_only=True, ai_only=True, expected_sha=value)
    def test_missing_manifest_target_is_rejected(self):
        with self.assertRaises(ValueError): release_files({}, voice_only=True, ai_only=True, expected_sha=self.sha)
    def test_matching_server_file_is_accepted(self):
        self.assertEqual(verify_voice_baseline(self.old,self.sha),self.sha)
    def test_server_drift_is_rejected(self):
        with self.assertRaises(ValueError): verify_voice_baseline(b'other writer changed the server',self.sha)
    def test_absent_server_file_is_rejected(self):
        with self.assertRaises(ValueError): verify_voice_baseline(None,self.sha)
if __name__=='__main__': unittest.main()
