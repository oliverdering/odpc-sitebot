"""Shared agent message envelope for one.control.

Transport-independent JSON Lines messages. Store in a private authenticated
inbox; this module validates only, it does not authorize senders.
"""
from datetime import datetime, timezone
import re

AGENTS = {"oxana", "claude", "claire", "lee", "monkey"}
KINDS = {"task", "ack", "result", "quota", "error"}
ID = re.compile(r"^[A-Za-z0-9_-]{8,80}$")

def validate_message(message):
    if not isinstance(message, dict):
        raise ValueError("Message must be an object")
    if message.get("sender") not in AGENTS or message.get("recipient") not in AGENTS | {"all"}:
        raise ValueError("Unknown sender or recipient")
    if message.get("kind") not in KINDS:
        raise ValueError("Unknown message kind")
    if not isinstance(message.get("id"), str) or not ID.fullmatch(message["id"]):
        raise ValueError("Invalid message ID")
    if not isinstance(message.get("correlationId"), str) or not ID.fullmatch(message["correlationId"]):
        raise ValueError("Invalid correlation ID")
    if not isinstance(message.get("payload"), dict):
        raise ValueError("Payload must be an object")
    stamp = message.get("createdAt")
    if not isinstance(stamp, str):
        raise ValueError("Missing timestamp")
    try:
        parsed = datetime.fromisoformat(stamp.replace("Z", "+00:00"))
    except ValueError as exc:
        raise ValueError("Invalid timestamp") from exc
    if parsed.tzinfo is None:
        raise ValueError("Timezone required")
    return message

# Authentication, replay protection, retention, per-agent permissions,
# and secure transport MUST be enforced by the inbox before production.
