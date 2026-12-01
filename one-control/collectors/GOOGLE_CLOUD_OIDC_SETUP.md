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


## Verified GitHub identity (GitHub repository API, 2026-12-01)
- Repository: `oliverdering/odpc-sitebot`
- Immutable `repository_id`: **1172668552**
- Immutable `repository_owner_id`: **212237757**
- Protected execution ref intended: `refs/heads/main`
- Google Cloud project: **NOT VERIFIED**; connected tools do not expose Google Cloud Resource Manager/IAM project listing. Repository search also found no existing GCP project configuration; absence from repository is not proof of no project.

**Exact OIDC provider condition (copy without placeholders):**

```cel
assertion.repository_id == '1172668552' &&
assertion.repository_owner_id == '212237757' &&
assertion.ref == 'refs/heads/main'
```

**Recommended mappings:**

```text
google.subject=assertion.sub,attribute.repository_id=assertion.repository_id,attribute.repository_owner_id=assertion.repository_owner_id
```

Bind `roles/iam.workloadIdentityUser` on the **dedicated service account** to:

```text
principalSet://iam.googleapis.com/projects/PROJECT_NUMBER/locations/global/workloadIdentityPools/odpc-github/attribute.repository_id/1172668552
```

The provider's immutable ID and branch condition must remain enforced; do not broaden to all GitHub repositories. Replace `PROJECT_NUMBER` only with the actual Google Cloud numeric project number after checking the project. This is a configuration plan, not evidence that any GCP resources or permissions have been created.

**First executable human-admin action:** Open https://console.cloud.google.com/cloud-resource-manager and select an existing authorized project (or explicitly create a dedicated one); record its project ID and number. Do not create duplicates without checking. Then implement the pool/provider/service account and restricted file-level Drive ACL.


## Verified GitHub identity (GitHub repository API, 2026-12-01)
- Repository: `oliverdering/odpc-sitebot`
- **Immutable repository ID: `1172668552`**
- **Immutable owner ID: `212237757`**
- Branch allowed: `refs/heads/main`
- Google Cloud project existence **not verified**: no Google Cloud Resource Manager/IAM connector is available; do not assume a project ID or number.

### Hardened provider attributes (replace earlier name-only example)
```text
google.subject=assertion.sub,attribute.repository_id=assertion.repository_id,attribute.repository_owner_id=assertion.repository_owner_id
```
Provider attribute condition:
```cel
assertion.repository_id == '1172668552' && assertion.repository_owner_id == '212237757' && assertion.ref == 'refs/heads/main'
```
Grant `roles/iam.workloadIdentityUser` on the **specific service account**, using:
```text
principalSet://iam.googleapis.com/projects/PROJECT_NUMBER/locations/global/workloadIdentityPools/odpc-github/attribute.repository_id/1172668552
```
The provider condition must also enforce owner ID and main branch; the principalSet alone does not. Replace `PROJECT_NUMBER` only with a verified Google Cloud project number.

### Next required human-authorized step
Open Google Cloud project selector, determine whether an existing suitable project is present and obtain its **project ID and numeric project number**. Do not create a duplicate project until existing projects are checked. Then configure WIF pool/provider and service account as described above; verify in Google Cloud IAM before setting GitHub Actions variables. No public Drive sharing.

## Selected Google Cloud project (user-confirmed console screenshot, 2026-12-01)
- Project name: `odpc`
- Project ID: `odpc-286117`
- Project number: `502307376498`
- Project is visible in Google Cloud console; API enablement, IAM roles, pools and service accounts are **not yet verified**.
- Workload Identity Provider resource after setup: `projects/502307376498/locations/global/workloadIdentityPools/odpc-github/providers/odpc-sitebot`.
- Intended service account email after creation: `odpc-onecontrol-drive-reader@odpc-286117.iam.gserviceaccount.com` (not confirmed to exist).
- Restrict issuer and attribute condition to `repository_id == 1172668552`, `repository_owner_id == 212237757`, `ref == refs/heads/main`.
