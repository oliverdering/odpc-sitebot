"""Local, opt-in hardware measurements; no network discovery or transmission."""
import argparse
import datetime
import json
import re
import shutil

def snapshot(device_id, disk_path=None):
    if not re.fullmatch(r"[a-z0-9_-]{1,48}", device_id):
        raise ValueError("Invalid pseudonymous device ID")
    import psutil
    memory = psutil.virtual_memory()
    row = {
        "schemaVersion": 1, "metricType": "hardware",
        "deviceId": device_id,
        "observedAt": datetime.datetime.now(datetime.timezone.utc).strftime("%Y-%m-%dT%H:%M:%SZ"),
        "cpuPercent": psutil.cpu_percent(interval=1),
        "memoryTotalBytes": memory.total,
        "memoryAvailableBytes": memory.available,
        "publicationApproved": False,
        "source": "local psutil"
    }
    if disk_path is not None:
        disk = shutil.disk_usage(disk_path)
        row.update(diskTotalBytes=disk.total, diskFreeBytes=disk.free)
    return row

def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("--device-id", required=True)
    parser.add_argument("--disk-path", help="Explicitly authorized local filesystem")
    args = parser.parse_args()
    print(json.dumps(snapshot(args.device_id, args.disk_path), allow_nan=False))

if __name__ == "__main__":
    main()
