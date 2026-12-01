import unittest
from datetime import datetime, timezone
from codexbar_import import convert

class CodexBarTests(unittest.TestCase):
    def test_mapping(self):
        now=datetime(2026,1,1,0,1,tzinfo=timezone.utc)
        payload={"provider":"codex","usage":{"updatedAt":"2026-01-01T00:00:00Z",
            "accountEmail":"private@example.invalid",
            "primary":{"usedPercent":28,"windowMinutes":300,"resetsAt":"2026-01-01T05:00:00Z"},
            "secondary":{"usedPercent":59,"windowMinutes":10080,"resetsAt":"2026-01-07T00:00:00Z"}}}
        rows=convert(payload,"Plus",now)
        self.assertEqual([r["remainingPercent"] for r in rows],[72,41])
        self.assertNotIn("private@example.invalid",str(rows))
        payload["usage"]["primary"]["usedPercent"]=101
        with self.assertRaises(ValueError):
            convert(payload,"Plus",now)
        payload["usage"]["primary"]["usedPercent"]=28
        with self.assertRaises(ValueError):
            convert(payload,"Plus",datetime(2026,1,1,1,tzinfo=timezone.utc))

    def test_claude(self):
        now=datetime(2026,1,1,0,1,tzinfo=timezone.utc)
        payload={"provider":"claude","usage":{"updatedAt":"2026-01-01T00:00:00Z",
            "primary":{"usedPercent":12,"windowMinutes":300,"resetsAt":"2026-01-01T05:00:00Z"}}}
        row=convert(payload,"Pro",now)[0]
        self.assertEqual((row["agent"],row["provider"],row["remainingPercent"]),("claude","Anthropic",88))
        payload["provider"]="gemini"
        with self.assertRaises(ValueError):
            convert(payload,"Pro",now)
