"""Normalize explicitly authorized Gemini app observations, not CLI or API quotas."""
from external_import import normalize

def convert(row, now=None):
    if not isinstance(row, dict) or row.get("product") != "Gemini app":
        raise ValueError("Gemini app provenance required")
    if row.get("source") not in ("CodexBar", "Win-CodexBar"):
        raise ValueError("Unsupported export source")
    if row.get("window") not in ("5h", "7d"):
        raise ValueError("Unsupported app window")
    if row.get("plan") not in ("Free", "Google AI Pro", "Google AI Ultra"):
        raise ValueError("Unverified plan")
    return normalize(dict(row, agent="claire", provider="Google"), now)
