import unittest
from unittest.mock import patch, MagicMock
import publish_metric as m

class PublisherTests(unittest.TestCase):
    def setUp(self):
        self.row = dict(schemaVersion=1, agent="claude", provider="Anthropic",
            product="Claude Code", plan="test", metricType="quota", window="5h",
            unit="percent", remainingPercent=42, observedAt="2026-01-01T00:00:00Z",
            resetAt="2026-01-01T05:00:00Z", source="test", status="ok")

    @patch.dict("os.environ", {}, clear=True)
    @patch("publish_metric.urllib.request.build_opener")
    def test_missing_key(self, opener):
        with self.assertRaises(ValueError):
            m.publish(self.row)
        opener.assert_not_called()

    def test_wrong_provider(self):
        self.row["provider"] = "OpenAI"
        with self.assertRaises(ValueError):
            m.publish(self.row)

    @patch.dict("os.environ", {"ODPC_OC_KEY_CLAUDE": "x"*32}, clear=True)
    @patch("publish_metric.urllib.request.build_opener")
    def test_private_acceptance(self, opener):
        response = opener.return_value.open.return_value.__enter__.return_value
        response.read.return_value = b'{"accepted":true,"publicationApproved":false}'
        self.assertTrue(m.publish(self.row)["accepted"])
        request = opener.return_value.open.call_args.args[0]
        self.assertEqual(request.full_url, m.BASE+"claude")
        self.assertEqual(request.get_header("X-odpc-key"), "x"*32)
        response.read.return_value = b'{"accepted":true,"publicationApproved":true}'
        with self.assertRaises(ValueError):
            m.publish(self.row)

    def test_no_redirect(self):
        self.assertIsNone(m.NoRedirect().redirect_request(None,None,302,None,None,"https://example.org"))

if __name__ == "__main__":
    unittest.main()
