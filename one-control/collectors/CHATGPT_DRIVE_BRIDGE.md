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


## Verified access check (2026-12-01)
- Google Drive folder metadata: `shared=false`, exactly one owner permission; **no service-account permission**.
- GitHub connector exposes no repository Actions secrets listing or management. Secret existence cannot be confirmed through this connector.
- GitHub Actions cannot read this folder as currently configured; a file ID alone does not grant access.
- Do not share the folder publicly or place a service-account JSON key in the repository.

## First safe end-to-end test checklist
1. Provision a dedicated read-only Google service account, grant it viewer permission on **only the snapshot file** (not the whole Drive), and store JSON credentials in Actions secret `ODPC_CHATGPT_DRIVE_CREDENTIALS`.
2. Produce an authentic snapshot using the ChatGPT Automations connector, then write it privately to a Drive JSON file through an authorized Drive writer; verify actual write and readback. Do not treat an invented test payload as genuine task data.
3. Set `ODPC_CHATGPT_DRIVE_FILE_ID` to that exact verified file ID. Configure WordPress Application Password secrets `ODPC_CHATGPT_WP_USER` and `ODPC_CHATGPT_WP_APP_PASSWORD` for an admin authorized by the existing REST route. Prefer a narrowly scoped dedicated capability in a follow-up hardening PR.
4. Trigger the manual-only Actions workflow, inspect status without logging private payloads, then verify the private WP admin snapshot and `publicationApproved=false`.
5. Only after a successful authenticated run and privacy review consider a daily schedule.

**Current release gate: BLOCKED pending authorized writer, service-account viewer grant, and secrets.**
