"""Fetch private aggregate reports using explicitly authorized Google credentials."""
import datetime as dt
import re
import os
import json

def count(value):
    if isinstance(value, bool) or not isinstance(value, (str, int, float)):
        raise ValueError("Invalid count")
    if isinstance(value, float) and not value.is_integer():
        raise ValueError("Fractional count")
    if isinstance(value, str) and not re.fullmatch(r"[0-9]{1,19}", value):
        raise ValueError("Invalid count")
    n = int(value)
    if not 0 <= n <= 2**63-1:
        raise ValueError("Count outside range")
    return n

def search_summary(data):
    rows = data.get("rows", [])
    if not rows:
        return {"clicks":0,"impressions":0}
    if len(rows) != 1:
        raise ValueError("Expected one aggregate row")
    result = {k: count(rows[0][k]) for k in ("clicks", "impressions")}
    if result["clicks"] > result["impressions"]:
        raise ValueError("Invalid clicks")
    return result

def analytics_summary(data):
    keys = ("activeUsers", "sessions", "screenPageViews")
    meta = data.get("metadata", {})
    if meta.get("subjectToThresholding") or meta.get("dataLossFromOtherRow"):
        raise ValueError("Incomplete report")
    headers = [h["name"] for h in data["metricHeaders"]]
    if sorted(headers) != sorted(keys):
        raise ValueError("Unexpected report schema")
    if not data.get("rows"):
        return {k:0 for k in keys}
    if len(data["rows"]) != 1:
        raise ValueError("Unexpected report row count")
    values = data["rows"][0]["metricValues"]
    if len(values) != 3:
        raise ValueError("Unexpected metric count")
    return {k: count(v["value"]) for k, v in zip(headers, values)}

def collect():
    from google.oauth2 import service_account
    from google.auth.transport.requests import AuthorizedSession
    try:
        info = json.loads(os.environ["GOOGLE_REPORTS_CREDENTIALS"])
    except json.JSONDecodeError:
        raise ValueError("Invalid Google credentials JSON in GitHub secret") from None
    try:
        credentials = service_account.Credentials.from_service_account_info(
            info,
            scopes=["https://www.googleapis.com/auth/analytics.readonly",
                    "https://www.googleapis.com/auth/webmasters.readonly"])
    except (ValueError, KeyError, TypeError):
        raise RuntimeError("Google service-account key invalid or incomplete") from None
    session = AuthorizedSession(credentials)
    property_id = os.environ["GA4_PROPERTY_ID"]
    if not re.fullmatch(r"[0-9]+", property_id):
        raise ValueError("Invalid GA4 property")
    from urllib.parse import quote
    site = os.environ["GSC_SITE_URL"]
    if site not in ("https://odpc.de/", "sc-domain:odpc.de"):
        raise ValueError("Unexpected site")
    end = dt.datetime.now(dt.timezone.utc).date() - dt.timedelta(days=3)
    start = end - dt.timedelta(days=27)
    dates = {"startDate": str(start), "endDate": str(end)}
    def post(url, body):
        response = session.post(url, json=body, timeout=30, allow_redirects=False)
        if response.status_code != 200:
            raise RuntimeError("Google report HTTP " + str(response.status_code))
        try:
            return response.json()
        except ValueError:
            raise RuntimeError("Google API returned invalid JSON: " + ("Search Console" if "searchconsole" in url else "GA4")) from None
    try:
        sc = search_summary(post("https://searchconsole.googleapis.com/webmasters/v3/sites/" +
            quote(site, safe="") + "/searchAnalytics/query", dict(dates, rowLimit=1)))
    except ValueError:
        raise RuntimeError("Search Console report validation failed") from None
    try:
        ga = analytics_summary(post("https://analyticsdata.googleapis.com/v1beta/properties/" +
            property_id + ":runReport", {"dateRanges":[dates], "metrics":[{"name":k} for k in
            ("activeUsers","sessions","screenPageViews")], "limit":1}))
    except ValueError:
        raise RuntimeError("GA4 report validation failed") from None
    return {"start":str(start), "end":str(end), "sc":sc, "ga4":ga}

def publish(report):
    import requests
    key = os.environ["ODPC_OC_GOOGLE_IMPORT_KEY"]
    if len(key) < 32:
        raise ValueError("Invalid import key")
    response = requests.post("https://odpc.de/wp-json/one-control/v1/google-import",
        json=report, headers={"X-ODPC-Key":key}, timeout=30, allow_redirects=False)
    if response.status_code != 200:
        raise RuntimeError("Import HTTP " + str(response.status_code))
    try:
        result = response.json()
    except ValueError:
        raise RuntimeError("WordPress import returned invalid JSON") from None
    if result.get("accepted") is not True or result.get("publicationApproved") is not False:
        raise RuntimeError("Import not confirmed")

if __name__ == "__main__":
    try:
        publish(collect())
    except Exception as exc:
        safe = str(exc) if isinstance(exc, (ValueError, RuntimeError)) else type(exc).__name__
        if isinstance(exc, ValueError) and safe not in ("Invalid GA4 property", "Unexpected site", "Invalid import key", "Invalid Google credentials JSON in GitHub secret"):
            safe = "Report validation: " + type(exc).__name__
        raise SystemExit("Google import failed: " + safe) from None
    print("PASS validated Google aggregate reports privately accepted")
