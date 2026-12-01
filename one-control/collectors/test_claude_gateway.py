import unittest
from unittest.mock import patch
from claude_collector import gateway_rows, transmit, iso

class ClaudeGatewayTests(unittest.TestCase):
    def setUp(self):
        self.now = 1800000000
        self.row = dict(status="ok", captured_at=iso(self.now-60), reset_at=iso(self.now+3600), remaining_percent=42)
    def test_windows(self):
        rows=list(gateway_rows([self.row,self.row],self.now))
        self.assertEqual([r["window"] for r in rows],["5h","7d"])
        self.assertEqual(rows[0]["remainingPercent"],42)
    def test_invalid(self):
        for changes in (dict(captured_at=iso(self.now-901)),dict(captured_at=iso(self.now+1)),dict(reset_at=None),dict(reset_at=iso(self.now)),dict(remaining_percent=float("nan")),dict(status="stale")):
            self.assertEqual(list(gateway_rows([dict(self.row,**changes)],self.now)),[])
    @patch("claude_collector.publish")
    @patch("claude_collector.build")
    def test_transport(self, build, publish):
        build.return_value=[self.row,self.row]
        self.assertEqual(transmit(now=self.now),2)
        self.assertEqual(publish.call_count,2)
