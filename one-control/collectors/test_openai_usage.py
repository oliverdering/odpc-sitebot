import unittest
from datetime import datetime, timezone
from openai_usage import normalize

class OpenAIUsageTests(unittest.TestCase):
    def test_windows(self):
        now = datetime(2026,1,1,0,1,tzinfo=timezone.utc)
        for window in ("5h","7d","monthly"):
            row = normalize(42,"2026-01-01T00:00:00Z","2026-01-02T00:00:00Z",window,"Plus",now)
            self.assertEqual(row["window"],window)
            self.assertEqual(row["agent"],"oxana-codex")
            self.assertEqual(row["remainingPercent"],42)
    def test_invalid(self):
        now = datetime(2026,1,1,1,0,tzinfo=timezone.utc)
        for value in (101,-1,True,float("nan"),42):
            with self.assertRaises(ValueError):
                normalize(value,"2026-01-01T00:00:00Z","2026-01-02T00:00:00Z","5h","Plus",now)
