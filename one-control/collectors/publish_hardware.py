import argparse
import json
import os
import urllib.request
from hardware_snapshot import snapshot

class NoRedirect(urllib.request.HTTPRedirectHandler):
    def redirect_request(self, *args, **kwargs):
        return None

def publish(row):
    key = os.environ.get("ODPC_OC_HARDWARE_KEY", "")
    if len(key) < 32:
        raise ValueError("Hardware key missing")
    import re
    device = row["deviceId"]
    if not re.fullmatch(r"[a-z0-9_-]{1,48}", device):
        raise ValueError("Invalid device ID")
    fields = ("schemaVersion", "metricType", "deviceId", "observedAt", "cpuPercent", "memoryTotalBytes", "memoryAvailableBytes", "diskTotalBytes", "diskFreeBytes")
    body = json.dumps({k: row[k] for k in fields if k in row}, allow_nan=False).encode()
    if len(body) > 4096:
        raise ValueError("Payload too large")
    req = urllib.request.Request("https://odpc.de/wp-json/one-control/v1/hardware/" + device, data=body, headers={"Content-Type": "application/json", "X-ODPC-Key": key}, method="POST")
    with urllib.request.build_opener(NoRedirect()).open(req, timeout=15) as response:
        result = json.loads(response.read(4096))
    if result.get("accepted") is not True or result.get("publicationApproved") is not False:
        raise ValueError("Private acceptance not confirmed")

def main():
    parser = argparse.ArgumentParser()
    parser.add_argument("--device-id", required=True)
    parser.add_argument("--disk-path")
    parser.add_argument("--publish", action="store_true")
    args = parser.parse_args()
    row = snapshot(args.device_id, args.disk_path)
    if args.publish:
        publish(row)
        print("Private observation accepted")
    else:
        print(json.dumps(row, allow_nan=False))

if __name__ == "__main__":
    main()
