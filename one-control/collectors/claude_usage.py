from datetime import datetime, timezone
import math

def normalize(item, plan, now=None):
    now = now or datetime.now(timezone.utc)
    if plan not in ("Pro", "Max", "Team", "Enterprise"):
        raise ValueError("Unsupported or unverified plan")
    windows = {"Claude Code – Sitzung (5 h)": "5h", "Claude Code – Woche (alle Modelle)": "7d"}
    if item.get("provider") != "Anthropic" or item.get("status") != "ok" or item.get("product") not in windows or item.get("source") != "claude-code-statusline:rate_limits":
        raise ValueError("Unsupported observation")
    def parse(value):
        if not isinstance(value, str):
            raise ValueError("Missing timestamp")
        d = datetime.fromisoformat(value.replace("Z", "+00:00"))
        if d.tzinfo is None:
            raise ValueError("Timezone required")
        return d.astimezone(timezone.utc)
    t, end = parse(item.get("captured_at")), parse(item.get("reset_at"))
    v = item.get("remaining_percent")
    if isinstance(v, bool) or not isinstance(v, (int, float)) or not math.isfinite(v) or not 0 <= v <= 100:
        raise ValueError("Invalid percentage")
    if not 0 <= (now-t).total_seconds() <= 900 or end <= now:
        raise ValueError("Stale observation")
    return dict(schemaVersion=1, provider="Anthropic", agent="claude", product="Claude Code", plan=plan, metricType="quota", window=windows[item["product"]], unit="percent", remainingPercent=v, observedAt=t.strftime("%Y-%m-%dT%H:%M:%SZ"), resetAt=end.strftime("%Y-%m-%dT%H:%M:%SZ"), source="Claude Code statusline", status="ok")
