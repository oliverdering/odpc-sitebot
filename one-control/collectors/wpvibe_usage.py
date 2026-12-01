"""Normalize usage from an authorized WPVibe get_profile response."""
import re
from datetime import datetime, timezone

def normalize(profile, observed_at):
    if not isinstance(profile, dict) or not isinstance(profile.get("usage"), str):
        raise ValueError("Usage unavailable")
    match = re.match(r"Usage: (\d{1,9}) of (\d{1,9}) calls used in the current rolling 24-hour window \((\d{1,9}) remaining\)\. Details: https://mcp\.wpvibe\.ai/account(?=\s|$)", profile["usage"])
    if not match:
        raise ValueError("Unsupported usage format")
    used, limit, remaining = map(int, match.groups())
    if limit <= 0 or remaining != max(0, limit - used):
        raise ValueError("Inconsistent usage")
    if not isinstance(observed_at, datetime) or observed_at.tzinfo is None:
        raise ValueError("Observation timestamp required")
    return dict(schemaVersion=1, provider="WPVibe", agent="wpvibe",
                metricType="quota", unit="calls", window="rolling24h",
                used=used, limit=limit, remaining=remaining,
                remainingPercent=100*remaining/limit,
                observedAt=observed_at.astimezone(timezone.utc).strftime("%Y-%m-%dT%H:%M:%SZ"),
                source="WPVibe get_profile", status="ok", publicationApproved=False)

def publish(row):
    import os
    import json
    import urllib.request
    from publish_metric import NoRedirect
    if row.get("agent")!="wpvibe" or row.get("provider")!="WPVibe":
        raise ValueError("Invalid observation")
    key=os.environ.get("ODPC_OC_KEY_WPVIBE","")
    if len(key)<32:
        raise ValueError("Agent key unavailable")
    fields=("schemaVersion","agent","provider","metricType","unit","window","used","limit","remaining","observedAt","source","status")
    payload=json.dumps({k:row[k] for k in fields},allow_nan=False).encode()
    if len(payload)>4096:
        raise ValueError("Observation too large")
    req=urllib.request.Request("https://odpc.de/wp-json/one-control/v1/metrics/wpvibe",data=payload,headers={"X-ODPC-Key":key,"Content-Type":"application/json"},method="POST")
    try:
        with urllib.request.build_opener(NoRedirect()).open(req,timeout=15) as res:
            result=json.loads(res.read(4096))
    except (OSError,ValueError):
        raise ValueError("Gateway rejected or unavailable") from None
    if not isinstance(result,dict) or result.get("accepted") is not True or result.get("publicationApproved") is not False:
        raise ValueError("Private acceptance not confirmed")
    return result
