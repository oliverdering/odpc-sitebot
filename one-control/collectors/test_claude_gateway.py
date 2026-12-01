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

class ClaudeCaptureFreshnessTests(unittest.TestCase):
    def test_capture_boundaries(self):
        import tempfile
        from pathlib import Path
        from claude_collector import capture, build
        import json
        now = 1800000000
        with tempfile.TemporaryDirectory() as directory:
            path = str(Path(directory) / "state.json")
            for age, reset, expected in ((900, now+60, "ok"), (901, now+60, "stale"), (-1, now+60, "stale"), (0, None, "invalid"), (0, now, "stale"), (0, float("inf"), "invalid")):
                with self.subTest(age=age, reset=reset):
                    self.assertTrue(capture(json.dumps({"rate_limits":{"five_hour":{"used_percentage":58,"resets_at":reset}}}),path,now-age))
                    row=build(path,now)[0]
                    self.assertEqual(row["status"],expected)
                    self.assertEqual(row["remaining_percent"],42 if expected=="ok" else None)
