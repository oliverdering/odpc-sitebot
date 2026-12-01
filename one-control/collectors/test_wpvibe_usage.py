import unittest
from datetime import datetime, timezone
from wpvibe_usage import normalize

class WPVibeUsageTests(unittest.TestCase):
    def test_usage(self):
        profile={"usage":"Usage: 52 of 100 calls used in the current rolling 24-hour window (48 remaining). Details: https://mcp.wpvibe.ai/account","email":"test@example.invalid"}
        now=datetime.now(timezone.utc)
        row=normalize(profile,now)
        self.assertEqual(row["remainingPercent"],48)
        self.assertNotIn("email",row)
        self.assertNotIn("resetAt",row)
        self.assertFalse(row["publicationApproved"])
        with self.assertRaises(ValueError):
            normalize({"usage":profile["usage"].replace("48 remaining","49 remaining")},now)
        with self.assertRaises(ValueError):
            normalize({},now)

    def test_over_limit_with_provider_suffix(self):
        profile={"usage":"Usage: 112 of 100 calls used in the current rolling 24-hour window (0 remaining). Details: https://mcp.wpvibe.ai/account More usage should become available in about 12 hours."}
        now=datetime.now(timezone.utc)
        row=normalize(profile,now)
        self.assertEqual(row["used"],112)
        self.assertEqual(row["remainingPercent"],0)
        with self.assertRaises(ValueError):
            normalize({"usage":profile["usage"].replace("0 remaining","1 remaining")},now)
