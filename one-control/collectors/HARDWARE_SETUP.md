# Hardware enrollment (0.3.2)

Only enroll ODPC-owned or explicitly authorized devices. No customer discovery.
Generate an independent 256-bit random key per device in a trusted local secret manager.
Configure the protected WordPress runtime constant ODPC_OC_HARDWARE_KEYS as a map from pseudonymous device IDs to keys. Never place keys in Git, chat, logs or public files. The matching client receives ODPC_OC_HARDWARE_KEY through its protected execution environment. No server secret provisioning is performed by this document.

## Windows and Linux
Use Python 3.11+ and a dedicated virtual environment. Install psutil from the trusted package index after dependency review. Obtain collectors from the reviewed repository release.
Run from the collectors directory:
```
python -m venv .venv
```
Windows: use .venv\Scripts\python.exe; Linux: use .venv/bin/python.
Using that interpreter, install psutil with -m pip install psutil.
Run publish_hardware.py --device-id lab-01 without --publish first. Review the local JSON. Optionally add --disk-path with an explicitly authorized local filesystem path.
After protected key configuration, run the same command with --publish. Expect Private observation accepted.
Use Windows Task Scheduler or a Linux systemd timer every five minutes under a dedicated least-privilege account. Inject the key from a protected environment, never command-line arguments. Avoid overlapping runs; do not retry immediately on failure.

## NAS
Use only vendor-supported Python or an approved container on an authorized NAS. The same collector may measure its execution environment, not necessarily the physical NAS. Container CPU/RAM figures must not be presented as host measurements without validation. No SMB scanning or customer NAS access. Vendor-specific host telemetry requires a separate adapter.

## Acceptance and rollback
Check the private integrations page for the enrolled ID, current timestamp and actual metrics. Missing or stale data means unknown, not offline. Stop the scheduled job and remove the device key to revoke access. Stored observations remain private and require separate authorized deletion. The central dashboard must operate independently of every device.
