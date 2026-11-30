"""Read collector JSON from stdin and publish only approved session aggregates.
Run in the authorized collector environment, never with credentials in Git.
"""
import argparse
import base64
import json
import os
import sys
import urllib.request

URL = "https://odpc.de/wp-json/one-control/v1/claude-quota"

class NoRedirect(urllib.request.HTTPRedirectHandler):
    def redirect_request(self, req, fp, code, msg, headers, newurl):
        return None

def main():
    parser = argparse.ArgumentParser()
    parser.add_argument("--publish", action="store_true", required=True,
                        help="Explicitly approve public display of session percentage")
    parser.parse_args()
    data = json.load(sys.stdin)
    rows = data if isinstance(data, list) else [data]
    matches = [r for r in rows if isinstance(r, dict)
               and r.get("provider") == "Anthropic"
               and r.get("product") == "Claude Code – Sitzung (5 h)"
               and r.get("status") == "ok"]
    if len(matches) != 1:
        raise SystemExit("No unique valid Claude session observation")
    row = matches[0]
    payload = {k: row[k] for k in ("provider", "product", "status",
               "remaining_percent", "captured_at", "reset_at")}
    payload["publish"] = True
    user = os.environ.get("ONE_CONTROL_WP_USER")
    password = os.environ.get("ONE_CONTROL_WP_APP_PASSWORD")
    if not user or not password:
        raise SystemExit("Authorized WordPress credentials unavailable")
    auth = base64.b64encode((user + ":" + password).encode()).decode()
    req = urllib.request.Request(URL, data=json.dumps(payload).encode(),
        headers={"Authorization": "Basic " + auth,
                 "Content-Type": "application/json"}, method="POST")
    try:
        with urllib.request.build_opener(NoRedirect()).open(req, timeout=15) as response:
            result = json.load(response)
    except (OSError, ValueError):
        raise SystemExit("Quota publication failed") from None
    if result.get("accepted") is not True:
        raise SystemExit("Quota not accepted")
    print("Claude session aggregate accepted")

if __name__ == "__main__":
    main()
