"""Offline-only receipt regression; never calls importer main or a remote endpoint."""
import importlib.util
import json
from pathlib import Path
import sys
import tempfile
import types
import unittest
from unittest.mock import patch
from urllib.error import HTTPError

sys.path.insert(0,str(Path(__file__).parent))
spec=importlib.util.spec_from_file_location('amk_import',Path(__file__).with_name('adminmonkey_ionos_knowledge_import.py'))
module=importlib.util.module_from_spec(spec)
# Only the local receipt writer is exercised; remote dependencies are explicit stubs.
with patch.dict(sys.modules,{'paramiko':types.SimpleNamespace(),
        'deploy_helpermonkey_v4':types.SimpleNamespace(HOST='example.invalid',USER='synthetic',PIN='synthetic')}):
    spec.loader.exec_module(module)

class FailureReceiptTests(unittest.TestCase):
    def test_gateway_error_never_claims_database_growth(self):
        with tempfile.TemporaryDirectory() as d:
            p=Path(d)/'failure.json'
            r=module.write_failure_receipt(HTTPError('https://example.invalid/secret',502,'upstream',{},None),p)
            self.assertEqual(json.loads(p.read_text()),r)
            self.assertEqual(r['http_status'],502)
            self.assertEqual(r['database_state'],'unknown_after_interrupted_request')
            self.assertIs(r['snapshot_published'],False)
            self.assertNotIn('new_document_versions',r)
            self.assertNotIn('database_connected',r)
            self.assertNotIn('secret',p.read_text())
    def test_does_not_change_previous_success_snapshot(self):
        with tempfile.TemporaryDirectory() as d:
            old=Path(d)/'database_progress.json';old.write_bytes(b'old verified snapshot')
            module.write_failure_receipt(HTTPError('https://example.invalid',504,'timeout',{},None),Path(d)/'failure.json')
            self.assertEqual(old.read_bytes(),b'old verified snapshot')
    def test_receipt_writer_never_calls_transport(self):
        with tempfile.TemporaryDirectory() as d,patch.object(module,'urlopen',side_effect=AssertionError('network forbidden')):
            module.write_failure_receipt(HTTPError('https://example.invalid',502,'gateway',{},None),Path(d)/'failure.json')

if __name__=='__main__':unittest.main()
