"""Import authorized Claude statusline observations; dry run by default."""
import argparse
import json
import sys
from claude_usage import normalize
from publish_metric import publish

def convert(data, plan):
    items = data if isinstance(data, list) else [data]
    if not 1 <= len(items) <= 2:
        raise ValueError("Expected one or two observations")
    rows = [normalize(item, plan) for item in items if isinstance(item, dict)]
    if len(rows) != len(items) or len({r["window"] for r in rows}) != len(rows):
        raise ValueError("Invalid or duplicate observation")
    return rows

def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("--plan", required=True, choices=["Pro","Max","Team","Enterprise"])
    parser.add_argument("--publish", action="store_true")
    args = parser.parse_args()
    try:
        raw = sys.stdin.buffer.read(1048577)
        if len(raw) > 1048576:
            raise ValueError("Input too large")
        rows = convert(json.loads(raw), args.plan)
        if args.publish:
            for row in rows:
                publish(row)
                print("Accepted privately: " + row["window"])
        else:
            print(json.dumps(rows, allow_nan=False))
    except (ValueError, KeyError, TypeError, OSError):
        sys.exit("Claude import failed; check observations and gateway configuration")

if __name__ == "__main__":
    main()
