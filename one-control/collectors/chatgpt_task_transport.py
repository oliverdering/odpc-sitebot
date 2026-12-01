#!/usr/bin/env python3
"""Private ChatGPT task snapshot transport. Never print task payloads."""
import json
import os
import sys
import urllib.request
from datetime import datetime, timezone

ALLOWED = {"scheduled", "completed", "failed", "running", "disabled", "unknown"}

def validate(raw):
    if raw.get("schemaVersion") != 1 or raw.get("source") != "ChatGPT Automations":
        raise ValueError("Invalid snapshot source")
    observed = datetime.fromisoformat(raw["observedAt"].replace("Z", "+00:00"))
    age = (datetime.now(timezone.utc) - observed).total_seconds()
    if not -60 <= age <= 900:
        raise ValueError("Snapshot not fresh")
    tasks = raw.get("tasks")
    if not isinstance(tasks, list) or len(tasks) > 100:
        raise ValueError("Invalid task count")
    for task in tasks:
        if not isinstance(task, dict) or not isinstance(task.get("id"), str) or not isinstance(task.get("title"), str) or task.get("status") not in ALLOWED:
            raise ValueError("Invalid task entry")
    return raw

def load_drive_snapshot(file_id, credentials_json):
    """Read an explicitly shared private file with read-only Drive OAuth."""
    import re
    from google.oauth2 import service_account
    from google.auth.transport.requests import AuthorizedSession
    if not re.fullmatch(r"[A-Za-z0-9_-]{10,128}", file_id):
        raise ValueError("Invalid Drive file ID")
    credentials = service_account.Credentials.from_service_account_info(
        json.loads(credentials_json),
        scopes=["https://www.googleapis.com/auth/drive.readonly"])
    response = AuthorizedSession(credentials).get(
        "https://www.googleapis.com/drive/v3/files/" + file_id,
        params={"alt": "media"}, timeout=15)
    response.raise_for_status()
    if len(response.content) > 65536:
        raise ValueError("Snapshot too large")
    return validate(response.json())

def main():
    file_id = os.environ["ODPC_CHATGPT_DRIVE_FILE_ID"]
    credentials_json = os.environ["ODPC_CHATGPT_DRIVE_CREDENTIALS"]
    target = os.environ.get("ODPC_CHATGPT_TARGET", "https://odpc.de")
    username = os.environ["ODPC_CHATGPT_WP_USER"]
    password = os.environ["ODPC_CHATGPT_WP_APP_PASSWORD"]
    if not target.startswith("https://"):
        raise ValueError("HTTPS required")
    import base64
    payload = load_drive_snapshot(file_id, credentials_json)
    auth = base64.b64encode((username + ":" + password).encode()).decode()
    request = urllib.request.Request(
        target.rstrip("/") + "/wp-json/one-control/v1/admin-chatgpt-tasks",
        data=json.dumps(payload, separators=(",", ":")).encode(),
        headers={"Authorization": "Basic " + auth, "Content-Type": "application/json"},
        method="POST",
    )
    with urllib.request.urlopen(request, timeout=15) as response:
        result = json.load(response)
    if result.get("accepted") is not True or result.get("publicationApproved") is not False:
        raise RuntimeError("Import not confirmed")
    print("Private task snapshot accepted; count:", result.get("count"))

if __name__ == "__main__":
    try:
        main()
    except Exception as exc:
        # Do not log request/response bodies or credential-bearing URLs.
        print("Private task transport failed:", type(exc).__name__, file=sys.stderr)
        sys.exit(1)
