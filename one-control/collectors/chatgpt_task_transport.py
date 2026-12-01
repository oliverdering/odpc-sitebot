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

def main():
    source = os.environ["ODPC_CHATGPT_SNAPSHOT_URL"]
    target = os.environ.get("ODPC_CHATGPT_TARGET", "https://odpc.de")
    username = os.environ["ODPC_CHATGPT_WP_USER"]
    password = os.environ["ODPC_CHATGPT_WP_APP_PASSWORD"]
    if not source.startswith("https://") or not target.startswith("https://"):
        raise ValueError("HTTPS required")
    # Snapshot endpoint must be independently authenticated; a secret URL alone is not sufficient.
    import base64
    source_token = os.environ["ODPC_CHATGPT_SOURCE_TOKEN"]
    req = urllib.request.Request(source, headers={"Authorization": "Bearer " + source_token, "Accept": "application/json"})
    with urllib.request.urlopen(req, timeout=15) as response:
        payload = validate(json.load(response))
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
