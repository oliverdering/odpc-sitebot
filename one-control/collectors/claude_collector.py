#!/usr/bin/env python3
"""one.control Claude-Collector.

Quelle: statusLine-JSON von Claude Code (Feld rate_limits, nur Pro/Max mit OAuth).
Inoffiziell, nur Prozentwerte. Es werden NIE Werte geschaetzt oder erfunden.

  capture : als statusLine-Befehl; liest JSON von stdin, speichert rate_limits.
  collect : liest gespeicherte Werte und gibt one.control-JSON aus (--out DATEI optional).

Env: ONE_CONTROL_STATE (optional, Pfad der Zwischendatei)
"""
import json, os, sys, time, tempfile
from datetime import datetime, timezone

SOURCE = "claude-code-statusline:rate_limits"
MAX_AGE = 6 * 3600
WINDOWS = (("five_hour", "Sitzung (5 h)"), ("seven_day", "Woche (alle Modelle)"))


def state_path():
    return os.path.expanduser(os.environ.get("ONE_CONTROL_STATE", "~/.one-control/claude-rate-limits.json"))


def to_epoch(v):
    if v is None or v == "":
        return None
    if isinstance(v, (int, float)):
        return float(v)
    return datetime.fromisoformat(str(v).replace("Z", "+00:00")).timestamp()


def iso(ts):
    return datetime.fromtimestamp(ts, timezone.utc).isoformat() if ts else None


def capture(raw, path=None, now=None):
    """Speichert rate_limits atomar. Gibt True zurueck, wenn geschrieben wurde."""
    path = path or state_path()
    try:
        data = json.loads(raw)
    except ValueError:
        return False
    rl = data.get("rate_limits") if isinstance(data, dict) else None
    if not rl:
        return False
    os.makedirs(os.path.dirname(path), exist_ok=True)
    fd, tmp = tempfile.mkstemp(dir=os.path.dirname(path))
    with os.fdopen(fd, "w") as f:
        json.dump({"captured_at": now or time.time(), "rate_limits": rl}, f)
    os.replace(tmp, path)
    return True


def build(path=None, now=None):
    path = path or state_path()
    now = now or time.time()
    try:
        with open(path) as f:
            st = json.load(f)
    except (OSError, ValueError):
        st = None
    out = []
    for key, label in WINDOWS:
        item = {"provider": "Anthropic", "product": "Claude Code \u2013 " + label,
                "kind": "subscription", "unit": "percent",
                "remaining_percent": None, "used_percent": None,
                "reset_at": None, "captured_at": None,
                "queried_at": iso(now), "source": SOURCE, "status": "unavailable"}
        try:
            w = ((st or {}).get("rate_limits") or {}).get(key)
            used = None if not w else w.get("used_percentage")
            if used is None:
                out.append(item); continue
            used = float(used)
            reset = to_epoch(w.get("resets_at"))
            cap = float(st["captured_at"])
        except (TypeError, ValueError, KeyError):
            item["status"] = "invalid"
            out.append(item); continue
        item["captured_at"] = iso(cap)
        item["reset_at"] = iso(reset)
        if not 0 <= used <= 100:
            item["status"] = "invalid"
        elif (reset and reset < now) or now - cap > MAX_AGE:
            item["status"] = "stale"  # kein Prozentwert, Fenster nicht mehr gueltig
        else:
            item.update(used_percent=round(used, 1), remaining_percent=round(100 - used, 1), status="ok")
        out.append(item)
    return out


def main(argv):
    cmd = argv[1] if len(argv) > 1 else "collect"
    if cmd == "capture":
        capture(sys.stdin.read())
        print("one.control")
    else:
        text = json.dumps(build(), ensure_ascii=False, indent=2)
        if "--out" in argv:
            with open(argv[argv.index("--out") + 1], "w", encoding="utf-8") as f:
                f.write(text)
        else:
            print(text)


if __name__ == "__main__":
    main(sys.argv)
