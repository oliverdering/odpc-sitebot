# Claire (Gemini) findings — 2026-11-29

Source: Claire's technical response supplied by the project owner. This is a review of a proposed collector, **not** evidence of live quota telemetry.

## Decision for one.control

- Gemini consumer app subscription remaining percentage and reset time: **UNAVAILABLE**. Never substitute API usage.
- Gemini API usage: potentially measurable for an authorized Google Cloud project. This is a different channel from the consumer subscription.
- Google Sheets: optional human-readable audit/reporting mirror, not an authenticated message broker.
- No paid services or new server. Do not provision billing or credentials without explicit approval.
- Never expose raw account identifiers, credentials or private usage snapshots on the public WordPress page.

## Integration review / blockers

Claire supplied proposed Python, tests and a GitHub Actions workflow, but reported no repository access and no live measured values. Do not present it as a deployed collector.

Before accepting the proposed code:
1. Validate the Google Cloud Monitoring time-series API request against the actual client signature; the proposed `interval_startTime` and `interval_endTime` parameters may not be supported by `googleapiclient` and should instead be checked against the documented `interval.startTime` / `interval.endTime` request parameters.
2. Match the request-count aggregation interval to the quota reset window. A rolling 1440-minute lookback is **not** equivalent to requests since Pacific midnight.
3. Avoid summing duplicate/overlapping dimensions and ensure the metric actually includes Gemini API traffic in the connected project.
4. Verify any model-specific limit and tier before calculating remaining percentage. A generic configured RPD cannot stand in for an independently verified per-model limit.
5. Keep credentials optional; do not enable monitoring access or billing as part of this commit.
6. Workflow scheduling is only effective from GitHub's default branch, not just from a feature branch; workflow dispatch and CI can test branch code.
7. A GitHub Actions artifact alone does not provide a live public dashboard data feed.

## Next proof point

Run a local/unit-test-only collector in GitHub CI that returns `null` for the consumer percentage, and add an authenticated Cloud Monitoring adapter only after a free, authorized project and quota limit are verified.

Official documentation supplied by Claire:
- https://ai.google.dev/gemini-api/docs/rate-limits
- https://cloud.google.com/monitoring/api/ref_v3/rest/v3/projects.timeSeries/list
- https://developers.google.com/workspace/sheets/api/limits
