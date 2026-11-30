"""Normalize real provider quota observations; no credentials or network calls."""
import math
from datetime import datetime, timezone

def normalize(provider, product, window, used_percent, reset_at=None):
    if isinstance(used_percent, bool) or not isinstance(used_percent, (int, float)) or not math.isfinite(used_percent) or not 0 <= used_percent <= 100:
        raise ValueError("Invalid measured percentage")
    return dict(provider=provider, product=product, window=window,
                remainingPercent=round(100-used_percent, 2), resetAt=reset_at,
                observedAt=datetime.now(timezone.utc).isoformat())

def claude_statusline(payload):
    result=[]
    for window in ("five_hour", "seven_day"):
        data=payload.get("rate_limits", {}).get(window)
        if isinstance(data, dict) and data.get("used_percentage") is not None:
            result.append(normalize("anthropic","claude-code",window,data["used_percentage"],data.get("resets_at")))
    return result

if __name__ == "__main__":
    assert normalize("test","test","test",25)["remainingPercent"] == 75
    assert claude_statusline({}) == []
    assert claude_statusline({"rate_limits":{"five_hour":{"used_percentage":100}}})[0]["remainingPercent"] == 0
    for invalid in (-1,101,float("nan"),True,None):
        try:
            normalize("test","test","test",invalid)
        except ValueError:
            continue
        raise AssertionError("Invalid input accepted")
