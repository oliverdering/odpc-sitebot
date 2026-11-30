"""End-to-end transport test with two simulated adapters.

This proves message persistence and reply routing, NOT a connection to
Anthropic, Gemini, DeepSeek or Microsoft consumer apps.
"""
import tempfile
import unittest
from datetime import datetime, timezone
from pathlib import Path
from inbox import Inbox

STAMP = datetime.now(timezone.utc).isoformat()

class ExchangeTests(unittest.TestCase):
    def test_request_reply_roundtrip(self):
        with tempfile.TemporaryDirectory() as folder:
            bus = Inbox(Path(folder) / "messages.db")
            bus.publish({
                "id": "request_0001", "correlationId": "task_000001",
                "sender": "oxana", "recipient": "claude", "kind": "task",
                "createdAt": STAMP, "payload": {"request": "capabilities"}
            })
            received = bus.receive("claude")
            self.assertEqual(len(received), 1)
            self.assertEqual(received[0]["payload"]["request"], "capabilities")
            bus.publish({
                "id": "response_0001", "correlationId": received[0]["correlationId"],
                "sender": "claude", "recipient": "oxana", "kind": "result",
                "createdAt": STAMP, "payload": {"supported": False, "reason": "test adapter only"}
            })
            replies = bus.receive("oxana")
            self.assertEqual(len(replies), 1)
            self.assertEqual(replies[0]["correlationId"], "task_000001")
            self.assertFalse(replies[0]["payload"]["supported"])
            bus.close()

if __name__ == "__main__":
    unittest.main()
