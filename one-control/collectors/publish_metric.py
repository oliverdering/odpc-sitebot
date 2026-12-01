"""Publish authorized real quota observations; no provider credentials collected."""
import json
import os
import sys
import urllib.request
import urllib.error

AGENTS = {"oxana-codex": "OpenAI", "oxana-work": "OpenAI",
          "claude": "Anthropic", "claire": "Google",
          "lee": "DeepSeek", "monkey": "Microsoft"}
BASE = "https://odpc.de/wp-json/one-control/v1/metrics/"

class NoRedirect(urllib.request.HTTPRedirectHandler):
    def redirect_request(self, *args, **kwargs):
        return None

def publish(row):
    if not isinstance(row, dict):
        raise ValueError("Invalid observation")
    agent = row.get("agent")
    if not isinstance(agent, str) or agent not in AGENTS or row.get("provider") != AGENTS[agent]:
        raise ValueError("Invalid agent or provider")
    if row.get("schemaVersion") != 1 or row.get("status") != "ok":
        raise ValueError("No valid observation")
    allowed = ("schemaVersion", "agent", "provider", "product", "plan",
               "metricType", "window", "unit", "remainingPercent",
               "observedAt", "resetAt", "source", "status")
    payload = json.dumps({k: row[k] for k in allowed}, allow_nan=False).encode()
    if len(payload) > 4096:
        raise ValueError("Observation too large")
    key = os.environ.get("ODPC_OC_KEY_" + agent.upper().replace("-", "_"), "")
    if len(key) < 32:
        raise ValueError("Agent key unavailable")
    req = urllib.request.Request(BASE + agent, data=payload,
        headers={"X-ODPC-Key": key, "Content-Type": "application/json"}, method="POST")
    try:
        with urllib.request.build_opener(NoRedirect()).open(req, timeout=15) as response:
            result = json.loads(response.read(4096))
    except urllib.error.HTTPError as exc:
        raise ValueError("Gateway HTTP " + str(exc.code)) from None
    except (OSError, ValueError):
        raise ValueError("Gateway unavailable or invalid response") from None
    if not isinstance(result, dict) or result.get("accepted") is not True or result.get("publicationApproved") is not False:
        raise ValueError("Private acceptance not confirmed")
    return result

if __name__ == "__main__":
    try:
        publish(json.load(sys.stdin))
    except (ValueError, KeyError, TypeError) as exc:
        sys.exit("Metric not published: " + (str(exc) if isinstance(exc, ValueError) and not isinstance(exc, json.JSONDecodeError) else "invalid input"))
    print("Private observation accepted")
