"""Read an authorized CodexBar JSON export from stdin; publish only on opt-in."""
import argparse
import json
import sys
from codexbar_import import convert
from publish_metric import publish

def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("--plan", required=True, choices=["Free","Plus","Pro","Max","Business","Team","Enterprise","Edu"])
    parser.add_argument("--publish", action="store_true")
    args = parser.parse_args()
    try:
        raw = sys.stdin.buffer.read(1048577)
        if len(raw) > 1048576:
            raise ValueError("Input too large")
        data = json.loads(raw)
        items = data if isinstance(data,list) else [data]
        if len(items) != 1:
            raise ValueError("Exactly one provider account required")
        rows = convert(items[0],args.plan)
        if args.publish:
            for row in rows:
                publish(row)
                print("Accepted privately: " + row["agent"] + " " + row["window"])
        else:
            print(json.dumps(rows,allow_nan=False))
    except (ValueError, KeyError, TypeError, OSError):
        sys.exit("Import failed; check source, timestamps, account and gateway configuration")

if __name__ == "__main__":
    main()
