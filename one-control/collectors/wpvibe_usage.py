"""Normalize usage from an authorized WPVibe get_profile response."""
import re
from datetime import datetime, timezone

def normalize(profile, observed_at):
    if not isinstance(profile, dict) or not isinstance(profile.get("usage"), str):
        raise ValueError("Usage unavailable")
    match = re.fullmatch(r"Usage: (\d{1,9}) of (\d{1,9}) calls used in the current rolling 24-hour window \((\d{1,9}) remaining\)\. Details: https://mcp\.wpvibe\.ai/account", profile["usage"])
    if not match:
        raise ValueError("Unsupported usage format")
    used, limit, remaining = map(int, match.groups())
    if limit <= 0 or used + remaining != limit:
        raise ValueError("Inconsistent usage")
    if not isinstance(observed_at, datetime) or observed_at.tzinfo is None:
        raise ValueError("Observation timestamp required")
    return dict(schemaVersion=1, provider="WPVibe", agent="wpvibe",
                metricType="quota", unit="calls", window="rolling24h",
                used=used, limit=limit, remaining=remaining,
                remainingPercent=100*remaining/limit,
                observedAt=observed_at.astimezone(timezone.utc).strftime("%Y-%m-%dT%H:%M:%SZ"),
                source="WPVibe get_profile", status="ok", publicationApproved=False)
