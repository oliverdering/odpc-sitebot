import unittest
from datetime import datetime, timezone
from unittest.mock import patch
from chatgpt_task_transport import validate, load_drive_snapshot

class TestSnapshot(unittest.TestCase):
    def payload(self):
        return {"schemaVersion":1,"source":"ChatGPT Automations","observedAt":datetime.now(timezone.utc).isoformat(),"tasks":[{"id":"Automation_12345678","title":"Test","status":"scheduled","lastRun":None,"nextRun":None}]}
    def test_reject_invalid_drive_id_without_auth(self):
        with self.assertRaises(ValueError):
            load_drive_snapshot("../invalid", "{}")
    def test_valid(self):
        self.assertEqual(len(validate(self.payload())["tasks"]),1)
    def test_reject_wrong_source(self):
        x=self.payload();x["source"]="Unverified"
        with self.assertRaises(ValueError):validate(x)
    def test_reject_unverified_status(self):
        x=self.payload();x["tasks"][0]["status"]="success"
        with self.assertRaises(ValueError):validate(x)
    def test_reject_stale(self):
        x=self.payload();x["observedAt"]="2020-01-01T00:00:00Z"
        with self.assertRaises(ValueError):validate(x)

if __name__=="__main__":
    unittest.main()
