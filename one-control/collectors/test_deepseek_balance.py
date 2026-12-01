import unittest
from deepseek_balance import normalize

class BalanceTests(unittest.TestCase):
    def test_currency(self):
        row={"currency":"USD","total_balance":"1.25","granted_balance":"0.25","topped_up_balance":"1.00"}
        data={"is_available":True,"balance_infos":[row,dict(row,currency="CNY")]}
        result=normalize(data)
        self.assertEqual(len(result["balances"]),2)
        self.assertEqual(result["balances"][0]["total_balance"],"1.25")
        self.assertFalse(result["publicationApproved"])
        self.assertNotIn("remainingPercent",result)
        with self.assertRaises(ValueError):
            normalize(dict(data,balance_infos=[row,row]))
        with self.assertRaises(ValueError):
            normalize(dict(data,balance_infos=[dict(row,total_balance="-1")]))
        with self.assertRaises(ValueError):
            normalize(dict(data,balance_infos=[dict(row,total_balance="NaN")]))
