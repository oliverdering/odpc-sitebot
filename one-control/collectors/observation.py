"""Validated, source-attributed observations for one.control.

This module accepts provider measurements supplied by an authorized collector.
It does not log in to consumer apps or infer ChatGPT/Claude subscription limits
from API billing. Never store credentials in the public dashboard.
"""
from datetime import datetime, timezone
from math import isfinite

ALLOWED = {"openai", "anthropic", "google", "deepseek", "microsoft"}
MAX_AGE_SECONDS = 900

def validate_observation(payload, now=None):
    if not isinstance(payload, dict):
        raise ValueError("Expected observation object")
    provider = payload.get("provider")
    if provider not in ALLOWED:
        raise ValueError("Unsupported provider")
    product = payload.get("product")
    window = payload.get("window")
    source = payload.get("source")
    if not all(isinstance(x, str) and 0 < len(x) <= 100 for x in (product, window, source)):
        raise ValueError("Missing product, window or provenance")
    remaining = payload.get("remainingPercent")
    if isinstance(remaining, bool) or not isinstance(remaining, (int, float)) or not isfinite(remaining) or not 0 <= remaining <= 100:
        raise ValueError("Missing or invalid measured quota")
    observed = payload.get("observedAt")
    if not isinstance(observed, str):
        raise ValueError("Missing observation time")
    try:
        timestamp = datetime.fromisoformat(observed.replace("Z", "+00:00"))
    except ValueError as exc:
        raise ValueError("Invalid observation time") from exc
    if timestamp.tzinfo is None:
        raise ValueError("Timezone required")
    current = now or datetime.now(timezone.utc)
    age = (current - timestamp).total_seconds()
    if age < -60 or age > MAX_AGE_SECONDS:
        raise ValueError("Stale or future measurement")
    reset = payload.get("resetAt")
    if reset is not None:
        if not isinstance(reset, str):
            raise ValueError("Invalid reset timestamp")
        try:
            parsed = datetime.fromisoformat(reset.replace("Z", "+00:00"))
            if parsed.tzinfo is None:
                raise ValueError("Timezone required")
        except ValueError as exc:
            raise ValueError("Invalid reset timestamp") from exc
    return {
        "provider": provider, "product": product, "window": window,
        "remainingPercent": round(float(remaining), 2),
        "source": source, "observedAt": timestamp.isoformat(),
        "resetAt": reset,
    }
