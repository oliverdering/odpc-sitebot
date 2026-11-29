# Claude quota assessment — user-provided report, 2026-11-29

**Status: unverified proposal, not a live quota feed.**

Claude reports:
- Claude consumer web/mobile subscription: no known official programmatic remaining-quota endpoint.
- Claude Code's `statusLine` may receive `rate_limits` data with 5-hour and weekly percentage/reset values in an authenticated Pro/Max session. This is not a supported general-purpose public API; availability and semantics require direct validation.
- Anthropic organization Admin Usage/Cost APIs concern API/organization consumption, not personal app subscription quota.
- A GitHub-hosted runner should **not** be provisioned with a personal Claude OAuth session or tokens to scrape the user's quota.
- Claude reported 11 synthetic unit tests, but no real subscription measurement was performed.
- No code files were included in the message received by Oxana; the report refers to separate attachments not available here.

## ODPC decision
- Keep Claude consumer gauge as `UNAVAILABLE` until an authorized, actually observed, fresh reading exists.
- Do not ask user to install a local collector: user operates from a phone and requested no new server or costs.
- Treat Claude Code `statusLine` as an optional future opt-in local telemetry source, not a prerequisite.
- No fake percentages or inferred reset times; stale readings must not be shown as current.
- GitHub Actions can validate collector code, but cannot conjure a consumer-app usage feed.

Next: compare with Claire's Gemini assessment, adapt dashboard statuses, and validate CI without paid services.
