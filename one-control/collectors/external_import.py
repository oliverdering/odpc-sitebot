"""Import explicitly mapped quota observations, not raw provider exports."""
from datetime import datetime, timezone
import math
from publish_metric import AGENTS, publish

SOURCES = {"CodexBar", "Win-CodexBar", "onWatch", "Mini Monitor"}
WINDOWS = {"5h", "7d", "monthly"}

def normalize(row, now=None):
    if not isinstance(row, dict):
        raise ValueError("Invalid input")
    if row.get("source") not in SOURCES:
        raise ValueError("Unknown source")
    agent = row.get("agent")
    if not isinstance(agent, str) or agent not in AGENTS or row.get("provider") != AGENTS[agent]:
        raise ValueError("Provider mismatch")
    if row.get("window") not in WINDOWS or row.get("status") != "ok":
        raise ValueError("Unsupported window or unavailable data")
    value = row.get("remainingPercent")
    if isinstance(value, bool) or not isinstance(value, (int, float)) or not math.isfinite(value) or not 0 <= value <= 100:
        raise ValueError("Invalid measured percentage")
    now = now or datetime.now(timezone.utc)
    def parse(key):
        value = row[key]
        if not isinstance(value, str):
            raise ValueError("Invalid timestamp")
        stamp = datetime.fromisoformat(value.replace("Z", "+00:00"))
        if stamp.tzinfo is None:
            raise ValueError("Timezone required")
        return stamp.astimezone(timezone.utc)
    observed, reset = parse("observedAt"), parse("resetAt")
    if not 0 <= (now-observed).total_seconds() <= 900 or reset <= now:
        raise ValueError("Stale observation")
    return dict(schemaVersion=1, agent=agent, provider=AGENTS[agent],
        product=row["product"], plan=row["plan"], metricType="quota",
        window=row["window"], unit="percent", remainingPercent=value,
        observedAt=observed.strftime("%Y-%m-%dT%H:%M:%SZ"),
        resetAt=reset.strftime("%Y-%m-%dT%H:%M:%SZ"),
        source=row["source"], status="ok")

def import_observation(row):
    return publish(normalize(row))
