"""Local durable message inbox, no third-party sessions required.

Agents can only participate when an authorized adapter actually submits messages.
SQLite storage remains private; the public dashboard must not expose raw messages.
"""
import json
import sqlite3
from pathlib import Path
from agent_bus import validate_message

SCHEMA = """
CREATE TABLE IF NOT EXISTS messages (
 id TEXT PRIMARY KEY,
 sender TEXT NOT NULL,
 recipient TEXT NOT NULL,
 kind TEXT NOT NULL,
 correlation_id TEXT NOT NULL,
 created_at TEXT NOT NULL,
 payload TEXT NOT NULL
);
CREATE INDEX IF NOT EXISTS idx_inbox ON messages(recipient,created_at);
"""

class Inbox:
    def __init__(self, path):
        self.path = str(Path(path))
        self.db = sqlite3.connect(self.path)
        self.db.executescript(SCHEMA)

    def publish(self, message):
        validate_message(message)
        with self.db:
            self.db.execute(
                "INSERT OR IGNORE INTO messages VALUES (?,?,?,?,?,?,?)",
                (message["id"], message["sender"], message["recipient"],
                 message["kind"], message["correlationId"],
                 message["createdAt"], json.dumps(message["payload"], separators=(",", ":"))))
        return message["id"]

    def receive(self, recipient, limit=100):
        if recipient not in {"oxana", "claude", "claire", "lee", "monkey"}:
            raise ValueError("Unknown recipient")
        rows = self.db.execute(
            "SELECT id,sender,recipient,kind,correlation_id,created_at,payload "
            "FROM messages WHERE recipient IN (?, 'all') ORDER BY created_at,id LIMIT ?",
            (recipient, min(max(int(limit), 1), 1000))).fetchall()
        return [dict(id=r[0], sender=r[1], recipient=r[2], kind=r[3],
                     correlationId=r[4], createdAt=r[5], payload=json.loads(r[6])) for r in rows]

    def close(self):
        self.db.close()
