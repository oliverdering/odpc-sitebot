import unittest
from datetime import datetime, timezone, timedelta
from import_claude_cli import convert

class ClaudeImportTest(unittest.TestCase):
    def row(self, weekly=False):
        now = datetime.now(timezone.utc)
        return dict(provider="Anthropic", status="ok",
            product="Claude Code – Woche (alle Modelle)" if weekly else "Claude Code – Sitzung (5 h)",
            source="claude-code-statusline:rate_limits", remaining_percent=42,
            captured_at=(now-timedelta(seconds=5)).isoformat(),
            reset_at=(now+timedelta(hours=1)).isoformat())

    def test_two_windows(self):
        rows = convert([self.row(), self.row(True)], "Pro")
        self.assertEqual([r["window"] for r in rows], ["5h", "7d"])
        self.assertTrue(all(r["agent"] == "claude" for r in rows))

    def test_duplicate(self):
        with self.assertRaises(ValueError):
            convert([self.row(), self.row()], "Pro")

    def test_invalid_second(self):
        bad = self.row(True)
        bad["remaining_percent"] = 101
        with self.assertRaises(ValueError):
            convert([self.row(), bad], "Pro")

    def test_invalid_input(self):
        for value in ([], [None], [self.row(), None], [self.row()]*3):
            with self.assertRaises(ValueError):
                convert(value, "Pro")

if __name__ == "__main__":
    unittest.main()
