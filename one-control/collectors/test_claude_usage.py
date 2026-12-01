import unittest
from datetime import datetime, timezone
from claude_usage import normalize

class ClaudeUsageTest(unittest.TestCase):
    def test_normalize(self):
        now = datetime(2026, 12, 1, 10, tzinfo=timezone.utc)
        row = dict(provider="Anthropic", status="ok", product="Claude Code – Sitzung (5 h)", source="claude-code-statusline:rate_limits", remaining_percent=42, captured_at="2026-12-01T09:59:00Z", reset_at="2026-12-01T12:00:00Z")
        self.assertEqual(normalize(row, "Pro", now)["window"], "5h")
        for change in (dict(remaining_percent=101), dict(captured_at="2026-12-01T09:00:00Z"), dict(reset_at=None), dict(status="unavailable")):
            with self.assertRaises(ValueError):
                normalize(dict(row, **change), "Pro", now)
        with self.assertRaises(ValueError):
            normalize(row, "Free", now)
