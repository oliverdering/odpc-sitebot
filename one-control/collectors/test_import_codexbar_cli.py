import json
import subprocess
import sys
import unittest
from pathlib import Path
from datetime import datetime, timezone, timedelta

class ImportCLITests(unittest.TestCase):
    def test_dry_run(self):
        now=datetime.now(timezone.utc)
        stamp=lambda t:t.strftime("%Y-%m-%dT%H:%M:%SZ")
        payload={"provider":"codex","usage":{"updatedAt":stamp(now),"primary":{"usedPercent":25,"windowMinutes":300,"resetsAt":stamp(now+timedelta(hours=1))}}}
        cmd=[sys.executable,str(Path(__file__).with_name("import_codexbar_cli.py")),"--plan","Plus"]
        result=subprocess.run(cmd,input=json.dumps([payload]),text=True,capture_output=True)
        self.assertEqual(result.returncode,0,result.stderr)
        self.assertEqual(json.loads(result.stdout)[0]["remainingPercent"],75)
        result=subprocess.run(cmd,input=json.dumps([payload,payload]),text=True,capture_output=True)
        self.assertNotEqual(result.returncode,0)
