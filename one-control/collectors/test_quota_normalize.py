"""Regression tests for measured quota normalization (no fake live data)."""
import importlib.util
import pathlib
import unittest

SOURCE = pathlib.Path(__file__).with_name("quota-normalize.py")
spec = importlib.util.spec_from_file_location("quota_normalize", SOURCE)
mod = importlib.util.module_from_spec(spec)
spec.loader.exec_module(mod)

class QuotaNormalizationTests(unittest.TestCase):
    def test_remaining(self):
        self.assertEqual(mod.normalize("anthropic", "claude", "five_hour", 25)["remainingPercent"], 75)
    def test_zero_and_full(self):
        self.assertEqual(mod.normalize("x", "y", "w", 0)["remainingPercent"], 100)
        self.assertEqual(mod.normalize("x", "y", "w", 100)["remainingPercent"], 0)
    def test_invalid_measurements(self):
        for value in (-1, 101, float("nan"), float("inf"), True, None, "25"):
            with self.subTest(value=value):
                with self.assertRaises(ValueError):
                    mod.normalize("x", "y", "w", value)
    def test_missing_windows_not_fabricated(self):
        self.assertEqual(mod.claude_statusline({}), [])
    def test_claude_two_windows(self):
        observations = mod.claude_statusline({"rate_limits": {
            "five_hour": {"used_percentage": 40, "resets_at": "2026-11-29T14:00:00Z"},
            "seven_day": {"used_percentage": 90}
        }})
        self.assertEqual([x["remainingPercent"] for x in observations], [60, 10])
        self.assertEqual(observations[0]["resetAt"], "2026-11-29T14:00:00Z")

if __name__ == "__main__":
    unittest.main()
