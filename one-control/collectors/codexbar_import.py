"""Convert documented CodexBar CLI usage JSON; no account access."""
import math
from external_import import normalize

def convert(payload, plan, now=None):
    if not isinstance(payload, dict):
        raise ValueError("Invalid usage payload")
    mapping = {"codex": ("oxana-codex", "OpenAI", "Codex"), "claude": ("claude", "Anthropic", "Claude Code")}
    provider_id = payload.get("provider")
    if not isinstance(provider_id, str) or provider_id not in mapping:
        raise ValueError("Unsupported provider")
    agent, provider, product = mapping[provider_id]
    usage = payload.get("usage")
    if not isinstance(usage, dict) or payload.get("error"):
        raise ValueError("Usage unavailable")
    rows = []
    seen = set()
    for name in ("primary", "secondary"):
        w = usage.get(name)
        if not isinstance(w, dict):
            continue
        window = {300:"5h",10080:"7d"}.get(w.get("windowMinutes"))
        if window is None:
            continue
        used = w.get("usedPercent")
        if isinstance(used,bool) or not isinstance(used,(int,float)) or not math.isfinite(used) or not 0 <= used <= 100:
            raise ValueError("Invalid used percentage")
        if window in seen:
            raise ValueError("Ambiguous duplicate window")
        seen.add(window)
        rows.append(normalize(dict(source="CodexBar",agent=agent,
            provider=provider,product=product,plan=plan,window=window,status="ok",
            remainingPercent=100-used,observedAt=usage["updatedAt"],
            resetAt=w["resetsAt"]),now))
    if not rows:
        raise ValueError("No supported quota windows")
    return rows
