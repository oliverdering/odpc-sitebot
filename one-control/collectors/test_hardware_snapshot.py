import sys
import types
import unittest
from unittest.mock import patch
from hardware_snapshot import snapshot

class HardwareTest(unittest.TestCase):
    def test_snapshot(self):
        fake = types.SimpleNamespace(virtual_memory=lambda: types.SimpleNamespace(total=1000, available=400), cpu_percent=lambda interval: 25.0)
        with patch.dict(sys.modules, {"psutil": fake}):
            row = snapshot("lab-01")
            self.assertEqual(row["cpuPercent"], 25)
            self.assertEqual(row["memoryAvailableBytes"], 400)
            self.assertFalse(row["publicationApproved"])
            self.assertNotIn("hostname", row)
            self.assertNotIn("diskTotalBytes", row)
            with self.assertRaises(ValueError):
                snapshot("invalid device")
