#!/usr/bin/env python3
"""Retire the verified ODPC seasonal module and check the public frontend."""
import stat
import base64
import hashlib
import hmac
import os
import time
from pathlib import Path
from urllib.request import Request, urlopen
from urllib.parse import urlsplit

import paramiko

HOST = "home119567219.1and1-data.host"
USER = "acc1461323326"
PIN = "SHA256:1gx2w8Rtv3wCgi7Jh8myf/KVd72cRQbow03UP8P095Q"
ROOT = "/clickandbuilds/Dering"
TARGET = ROOT + "/wp-content/mu-plugins/odpc-grinch-home.php"
BACKUP = Path("grinch-backups/previous.php")
KNOWN_RELEASES = {
    "5aae0f2083dd6b023b445a70eff4a1fbc10f528032162cd102104a94738098c9",
    "7d5944310bca485b76464fd9e04a817c90890baa9dee1a1491979f0bf5180ef7",
    "09ab20fe19d798cb38204d220f294f3812cb72d6fb66aa931dda81180e4661bf",
}
LIMIT = 15000
MARKERS = (b"odpc-grinch-home-script", b"odpc-grinch-toggle", b"odpc-grinch-home-style",
           b'id="og-stage"', b'id="og-template"')
PAGES = ("", "ki-mediathek", "news-signals", "contact-me", "remote-fernwartung",
         "ki-mediathek-news-signals-sendeschluss")


def page(path):
    url = "https://odpc.de/" + path + "?grinch_qa=" + str(time.time_ns())
    req = Request(url, headers={"Cache-Control": "no-cache", "User-Agent": "ODPC-Grinch-QA"})
    with urlopen(req, timeout=20) as response:
        final = urlsplit(response.url)
        if (response.status != 200 or final.hostname != "odpc.de"
                or final.scheme != "https" or final.path.strip("/") != path):
            raise RuntimeError("Unexpected public response on /" + path)
        html = response.read(3_000_000)
        if b"</body>" not in html.lower():
            raise RuntimeError("Incomplete HTML on /" + path)
        return html


def verify_absence():
    for path in PAGES:
        html = page(path)
        if any(marker in html for marker in MARKERS):
            raise RuntimeError("Seasonal module still present on /" + path)
        print("PASS original public HTML /" + path, flush=True)


def remote_read(sftp, path):
    with sftp.open(path, "rb") as handle:
        data = handle.read(LIMIT + 1)
    if len(data) > LIMIT:
        raise RuntimeError("Grinch module exceeds size limit")
    return data


def install(sftp, data):
    tmp = TARGET + ".deploying"
    with sftp.open(tmp, "wb") as handle:
        handle.write(data)
    if not hmac.compare_digest(hashlib.sha256(remote_read(sftp, tmp)).digest(),
                               hashlib.sha256(data).digest()):
        raise RuntimeError("Upload checksum mismatch")
    sftp.posix_rename(tmp, TARGET)


def retire(sftp):
    sftp.stat(ROOT + "/wp-config.php")
    try:
        target = sftp.lstat(TARGET)
    except FileNotFoundError:
        verify_absence()
        return
    if not stat.S_ISREG(target.st_mode):
        raise RuntimeError("Unexpected installation target type")
    previous = remote_read(sftp, TARGET)
    if hashlib.sha256(previous).hexdigest() not in KNOWN_RELEASES:
        raise RuntimeError("Unknown live file; removal stopped")
    page("")
    BACKUP.parent.mkdir(exist_ok=True)
    BACKUP.write_bytes(previous)
    if BACKUP.read_bytes() != previous:
        raise RuntimeError("Recovery copy verification failed")
    sftp.remove(TARGET)
    try:
        for attempt in range(3):
            try:
                verify_absence()
                return
            except (OSError, RuntimeError):
                if attempt == 2:
                    raise
                time.sleep(3)
    except Exception:
        install(sftp, previous)
        if remote_read(sftp, TARGET) != previous:
            raise RuntimeError("Restored module checksum mismatch")
        print("ROLLBACK completed", flush=True)
        raise


def main():
    password = os.environ["ODPC_SFTP_PASSWORD"]
    with paramiko.Transport((HOST, 22)) as transport:
        transport.start_client(timeout=25)
        digest = hashlib.sha256(transport.get_remote_server_key().asbytes()).digest()
        actual = "SHA256:" + base64.b64encode(digest).decode().rstrip("=")
        if not hmac.compare_digest(PIN, actual):
            raise RuntimeError("SFTP host key mismatch")
        transport.auth_password(USER, password)
        if not transport.is_authenticated():
            raise RuntimeError("SFTP authentication failed")
        with paramiko.SFTPClient.from_transport(transport) as sftp:
            retire(sftp)


if __name__ == "__main__":
    main()
