# one.control — GitHub OIDC to Google Drive (no JSON key)

Status: **configuration instructions, not proof of configured access**. The private snapshot folder ID is `1kfAmhNZ7emb_BMC5HpKPZerhx00moEqc`. Do not share the folder publicly. The Drive file ID is a separate, not-yet-established value.

## Google Cloud console / gcloud
1. Select an existing Google Cloud project, enable **IAM Credentials API**, **Security Token Service API** and **Google Drive API** as needed. Ensure billing/org policies allow federation.
2. Create a dedicated service account `odpc-onecontrol-drive-reader` with **no project-wide Drive or editor roles**.
3. Create Workload Identity Pool `odpc-github`, OIDC provider `odpc-sitebot` with issuer `https://token.actions.githubusercontent.com`.
4. Attribute mapping:
   - `google.subject=assertion.sub`
   - `attribute.repository=assertion.repository`
   - `attribute.ref=assertion.ref`
   - `attribute.workflow_ref=assertion.job_workflow_ref` (optional)
5. **Provider attribute condition:** `assertion.repository == 'oliverdering/odpc-sitebot' && assertion.repository_id == '1172668552' && assertion.repository_owner_id == '212237757' && assertion.ref == 'refs/heads/main'`. Verified GitHub numeric IDs: repository_id `1172668552`, repository_owner_id `212237757`. Require both in the provider attribute condition. Keep the workflow manual-only.
6. Grant `roles/iam.workloadIdentityUser` **on this service account**, to principalSet `principalSet://iam.googleapis.com/projects/PROJECT_NUMBER/locations/global/workloadIdentityPools/odpc-github/attribute.repository/oliverdering/odpc-sitebot`. This is not a project-wide editor grant.
7. In Google Drive, share **only the JSON snapshot file** with the service-account email as **Viewer**. No public link, no folder-wide grant. A service-account email alone does not provide Drive access.
8. GitHub repository **Actions Variables**:
   - `ODPC_GCP_WORKLOAD_IDENTITY_PROVIDER` = `projects/PROJECT_NUMBER/locations/global/workloadIdentityPools/odpc-github/providers/odpc-sitebot`
   - `ODPC_GCP_SERVICE_ACCOUNT` = `odpc-onecontrol-drive-reader@PROJECT_ID.iam.gserviceaccount.com`
9. GitHub **Actions Secrets**:
   - `ODPC_CHATGPT_DRIVE_FILE_ID` = verified private JSON file ID
   - `ODPC_CHATGPT_WP_USER` and `ODPC_CHATGPT_WP_APP_PASSWORD` = WordPress application-password credentials. The current WP endpoint requires `manage_options`; plan least-privilege hardening before release.
10. The workflow uses `google-github-actions/auth@v3` with `id-token: write` and `google.auth.default()` (ADC), requesting `drive.readonly` scope. **No service-account JSON key** is created or stored.

## Release verification
- Real ChatGPT automation writes a fresh private JSON snapshot to Drive via an authorized writer (not yet implemented).
- Verify file owner-only + service-account Viewer ACL, and confirm public/anonymous read is denied.
- Run the workflow manually **from main after a reviewed merge**; the provider intentionally denies PR-branch runs.
- Verify Google auth, Drive read, freshness/schema validation, private WordPress POST and private admin readback.
- Confirm `publicationApproved=false`, no private task data in public pages, GitHub logs, artifacts or commits.
- Only then add a schedule.

Note: OIDC auth applies to GitHub **reading** Drive; it does not create a ChatGPT-to-Drive writer.

## Verified GitHub identity (2026-12-01)
GitHub repository API: `oliverdering/odpc-sitebot` repository ID `1172668552`; owner `oliverdering` ID `212237757`; default branch `main`. The WIF provider must require these numeric IDs **and** `refs/heads/main`. These checks are documented, not yet deployed to Google Cloud IAM.
