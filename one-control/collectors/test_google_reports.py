import unittest
from google_reports import count, search_summary, analytics_summary

class GoogleReportsTest(unittest.TestCase):
    def test_counts(self):
        for value in (True, -1, 1.5, "1.5", "x", 2**63):
            with self.assertRaises(ValueError):
                count(value)
        self.assertEqual(count("123"), 123)

    def test_search(self):
        self.assertEqual(search_summary({"rows":[{"clicks":2,"impressions":3}]}),
                         {"clicks":2,"impressions":3})
        with self.assertRaises(ValueError):
            search_summary({"rows":[{"clicks":4,"impressions":3}]})
        self.assertEqual(search_summary({}), {"clicks":0,"impressions":0})

    def test_analytics(self):
        data = {"metricHeaders":[{"name":k} for k in ("activeUsers","sessions","screenPageViews")],
                "rows":[{"metricValues":[{"value":str(n)} for n in (1,2,3)]}]}
        self.assertEqual(analytics_summary(data)["sessions"], 2)
        empty = dict(data, rows=[])
        self.assertEqual(analytics_summary(empty), {"activeUsers":0,"sessions":0,"screenPageViews":0})
        data["metadata"] = {"subjectToThresholding":True}
        with self.assertRaises(ValueError):
            analytics_summary(data)
