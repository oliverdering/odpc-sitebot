"""Normalize real account usage observations, without scraping or API billing inference."""
from datetime import datetime, timezone
import math

def normalize(remaining, observed, reset, window, plan, now=None):
    if isinstance(remaining, bool) or not isinstance(remaining, (int, float)) or not math.isfinite(remaining) or not 0 <= remaining <= 100:
        raise ValueError("Invalid measured percentage")
    now = now or datetime.now(timezone.utc)
    def parse(value):
        d = datetime.fromisoformat(value.replace("Z", "+00:00"))
        if d.tzinfo is None:
            raise ValueError("Timezone required")
        return d.astimezone(timezone.utc)
    t, end = parse(observed), parse(reset)
    if not 0 <= (now-t).total_seconds() <= 900 or end <= now:
        raise ValueError("Stale observation")
    if window not in ("5h", "7d", "monthly") or plan not in ("Plus", "Pro", "Business", "Enterprise", "Edu"):
        raise ValueError("Unsupported window or plan")
    return dict(schemaVersion=1, provider="OpenAI", agent="oxana-codex",
        product="Shared Work and Codex allowance", plan=plan, metricType="quota",
        window=window, unit="percent", remainingPercent=remaining,
        observedAt=t.strftime("%Y-%m-%dT%H:%M:%SZ"), resetAt=end.strftime("%Y-%m-%dT%H:%M:%SZ"),
        source="authorized account usage observation", status="ok")
# Canonical observation only: the UI must reference this pool for both agents.
# No automatic account access or public publication is provided by this module.
