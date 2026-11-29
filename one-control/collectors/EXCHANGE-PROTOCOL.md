# one.control — shared AI quota exchange protocol (v1)

Goal: independent authorized agents publish measured quota observations to one central inbox. GitHub is the transport/audit layer; the public WordPress dashboard is read-only.

## Contract
Each observation is a JSON object with:
- provider: openai | anthropic | google | deepseek | microsoft
- product: exact metered product (e.g. claude-code; never equate API with mobile subscription)
- window: quota window identifier
- remainingPercent: number 0..100 **only if actually measured**
- resetAt: ISO-8601 timestamp or null
- observedAt: ISO-8601 timestamp with timezone
- source: verifiable authorized source identifier, not credentials

No observation = **not connected**, never 100% or 0%. Expire readings after 15 minutes. A provider outage signal is not a personal quota reading.

## Publishing flow
1. A provider-specific authorized collector reads its own usage source.
2. Collector validates data with `one-control/collectors/observation.py`.
3. Collector publishes a private authenticated payload to a secured inbox or private repository (never public user-specific usage).
4. A scheduled aggregator selects the latest valid observation per provider/product/window.
5. Aggregator exports **approved aggregate values only** to one.control; no tokens, session cookies, account identifiers or raw billing details.

## Integration status
- GitHub connection: available for code/PR updates, not evidence of access to other vendors' quota.
- Android app login / Google SSO: not a delegated API token for extracting subscription quotas.
- GitHub Actions: may schedule collectors where official APIs and credentials exist; it cannot extract mobile-app quotas just by being connected.
- Google Sheets: optional operator-facing staging and audit view, but not a secure secret store. Never publish personal usage in a public sheet.
- No real provider quota feed is connected by this document alone.

## Acceptance criteria
1. A genuine provider-specific measurement is captured with provenance and reset window.
2. Missing/stale data is grey, not green.
3. Credentials stay server-side, least-privilege and encrypted.
4. One end-to-end test verifies ingestion, aggregation and public read-only rendering.
5. Only then enable a live gauge.
