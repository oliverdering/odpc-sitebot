# Private Google Drive snapshot bridge — integration gate

Drive folder was created and its metadata read back on 2026-12-01.
- Folder ID: `1kfAmhNZ7emb_BMC5HpKPZerhx00moEqc`
- Sharing: `shared=false`; owner-only permission at verification time.
- This folder is **not** an authenticated HTTPS JSON endpoint and must not be used as `ODPC_CHATGPT_SNAPSHOT_URL`.

## Required implementation before release
1. Establish an authorized ChatGPT Automations -> Drive file writer. Verify a real snapshot can be written and subsequently updated, with no public sharing.
2. Configure a narrowly scoped Google service account or another supported OAuth client to read only the snapshot file; verify that GitHub Actions can retrieve the file with credentials in Actions secrets.
3. Adapt `chatgpt_task_transport.py` to read the Drive API using authenticated Google credentials (the existing bearer-protected HTTPS URL flow is **not** a Google Drive connector).
4. Retain source schema and freshness validation, private WordPress application-password POST, and no task payload logging.
5. Confirm an actual successful private WordPress admin import and readback before enabling any schedule.

Never expose task titles, IDs, customer information, OAuth tokens, or application passwords in repository files, logs, or artifacts. No WPVibe calls.
