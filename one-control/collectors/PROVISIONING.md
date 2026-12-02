# one.control — Agent provisioning

The deployed gateway requires HTTPS and an independent environment variable for each agent:
- ODPC_OC_KEY_OXANA_CODEX
- ODPC_OC_KEY_OXANA_WORK
- ODPC_OC_KEY_CLAUDE
- ODPC_OC_KEY_CLAIRE
- ODPC_OC_KEY_LEE
- ODPC_OC_KEY_MONKEY

Generate independent random 256-bit secrets in the authorized secret-management environment. Never print them in CI logs, commit them, or paste them into chat. Configure the matching variable in the WordPress PHP runtime and only the corresponding authorized collector environment. Verify that PHP getenv can access the variable without exposing its value. GitHub Actions secrets alone do not configure the PHP runtime.

Do not use a public web-root file for secrets. If the hosting platform cannot inject environment variables, stop and evaluate an approved protected server-side configuration mechanism.

Run publish_metric.py with an actual, authorized, fresh observation via stdin. Never submit synthetic production observations. Expected response: accepted=true, publicationApproved=false. Missing or incorrect keys must return 403. Repeated observations must return 409; excessive submissions in the same window must return 429. Use isolated staging for synthetic tests.

Rotate individual keys on suspected exposure. Revoke the old key in the server runtime and update only the corresponding collector. Do not publish private usage data without explicit approval.

No subscription upgrade or permanent private PC is required by this provisioning procedure. Actual provider access remains a separate prerequisite.

## Production provisioning gate

The gateway resolves a runtime environment variable first and an administrator-defined protected PHP constant second. Private diagnostics report only whether the effective key resolves; they never return its value.

Before provisioning, verify the hosting document-root mappings for all domains sharing the account. A successful PHP read of a temporary nonsecret file outside the primary document root is not sufficient proof of isolation. Ambiguous HTTP responses or unverified mappings block file-based secret provisioning. Do not create a secret file in that location until isolation is established.

Use existing authorized secret storage only. GitHub repository secrets are appropriate for authorized CI collectors, not a substitute for server-side configuration. Provision each collector separately, and do not give a read-only monitoring identity write access. WPVibe requires its own independent ODPC_OC_KEY_WPVIBE if its gateway route is used. No billing activation or new paid service is required by this design.

## Preferred alternative to a shared hosting secret file

First evaluate native PHP runtime environment injection through the existing hosting administration. Verify only effective key readiness through the authenticated diagnostics. Do not expose phpinfo or environment dumps. If native injection is unavailable, an administrator must establish an isolated server-side configuration location before using PHP constants.

Acceptance sequence: provision one independent agent key in the approved runtime and its authorized collector; verify effective readiness for that agent only; verify denial for absent and incorrect credentials; publish a genuine authorized observation; verify private acceptance; then provision remaining agents individually. Roll back by revoking the individual key. Do not enable a shared master key or broaden the monitoring account's permissions.

## Dedicated vault status
The /OneControl directory passed mode 0700, temporary file mode 0600, PHP readability and cleanup checks. Eight tested HTTP URLs did not expose the nonsecret marker; randomized control URLs returned matching status codes. The administrator confirmed the hosting configuration is in order, but independent domain mapping and additional SFTP identity isolation remain unverified. Do not equate this confirmation with a technical isolation test. No production keys have been stored. Prefer native runtime injection; retain the provisioning gate for file-based secrets.
