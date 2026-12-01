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
