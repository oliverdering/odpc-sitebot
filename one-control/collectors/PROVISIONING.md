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
