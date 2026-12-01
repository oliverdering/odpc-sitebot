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
