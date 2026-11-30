import unittest
from datetime import datetime, timezone, timedelta
from observation import validate_observation

NOW = datetime(2026, 11, 29, 12, 0, tzinfo=timezone.utc)
BASE = {"provider": "anthropic", "product": "claude-code", "window": "five_hour",
        "remainingPercent": 35, "source": "authorized-collector",
        "observedAt": NOW.isoformat(), "resetAt": None}

class ObservationTests(unittest.TestCase):
    def test_valid(self):
        self.assertEqual(validate_observation(BASE, NOW)["remainingPercent"], 35)
    def test_missing_source(self):
        with self.assertRaises(ValueError):
            validate_observation({**BASE, "source": ""}, NOW)
    def test_missing_measurement(self):
        with self.assertRaises(ValueError):
            validate_observation({**BASE, "remainingPercent": None}, NOW)
    def test_stale(self):
        with self.assertRaises(ValueError):
            validate_observation({**BASE, "observedAt": (NOW-timedelta(minutes=20)).isoformat()}, NOW)
    def test_future(self):
        with self.assertRaises(ValueError):
            validate_observation({**BASE, "observedAt": (NOW+timedelta(minutes=5)).isoformat()}, NOW)
    def test_unrecognized_provider(self):
        with self.assertRaises(ValueError):
            validate_observation({**BASE, "provider": "other"}, NOW)

if __name__ == "__main__":
    unittest.main()
