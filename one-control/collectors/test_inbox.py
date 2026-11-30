import tempfile
import unittest
from pathlib import Path
from inbox import Inbox

MESSAGE = {"id":"msg_00000001","sender":"oxana","recipient":"claude",
           "kind":"task","correlationId":"task_00000001",
           "createdAt":"2026-11-29T12:00:00Z","payload":{"action":"report-capabilities"}}

class InboxTests(unittest.TestCase):
    def test_persist_and_deduplicate(self):
        with tempfile.TemporaryDirectory() as folder:
            path = Path(folder) / "inbox.sqlite3"
            bus = Inbox(path)
            bus.publish(MESSAGE)
            bus.publish(MESSAGE)
            self.assertEqual(len(bus.receive("claude")), 1)
            self.assertEqual(bus.receive("claire"), [])
            bus.close()
            reopened = Inbox(path)
            self.assertEqual(reopened.receive("claude")[0]["payload"]["action"], "report-capabilities")
            reopened.close()

if __name__ == "__main__":
    unittest.main()
