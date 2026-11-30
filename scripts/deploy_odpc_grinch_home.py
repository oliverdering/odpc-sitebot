#!/usr/bin/env python3
"""Publish or restore the single ODPC Grinch module. Credentials stay in Actions."""
import argparse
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
SOURCE = Path("site-deploy/odpc.de/odpc-grinch-home.php")
TARGET = ROOT + "/wp-content/mu-plugins/odpc-grinch-home.php"
BACKUP = Path("grinch-backups/previous.php")
BASELINE_SHA256 = "09ab20fe19d798cb38204d220f294f3812cb72d6fb66aa931dda81180e4661bf"
LIMIT = 15000
MARKER = b'id="odpc-grinch-home-script"'
VERSION = b'id="odpc-grinch-home-script" data-version="2.1.0"'
PREVIOUS_VERSION = b'id="odpc-grinch-home-script" data-version="2.0.0"'
PREVIOUS_SHA256 = "7d5944310bca485b76464fd9e04a817c90890baa9dee1a1491979f0bf5180ef7"
ARTWORK = (b'il_510x638.8919362917_i12n.jpg', b'il_794xN.8755618508_l745.jpg', b'p_72223.jpg',
           b'il_680x540.7487668588_21wf-1.jpg', b'il_680x540.8794435276_s204.jpg')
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


def verify(version):
    for path in PAGES:
        html = page(path)
        count = int(version is not None or path == "")
        if html.count(MARKER) != count or (version and html.count(version) != 1):
            raise RuntimeError("Unexpected Grinch version on /" + path)
        if version is None and (VERSION in html or PREVIOUS_VERSION in html):
            raise RuntimeError("Expected homepage-only baseline on /" + path)
        if version == VERSION and not all(name in html for name in ARTWORK):
            raise RuntimeError("Missing supplied artwork on /" + path)
        print("PASS public HTML /" + path, flush=True)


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


def publish(sftp, release, baseline, prior, mode):
    sftp.stat(ROOT + "/wp-config.php")
    previous = remote_read(sftp, TARGET)
    versions = {baseline: None, prior: PREVIOUS_VERSION, release: VERSION}
    if previous not in versions:
        raise RuntimeError("Remote module differs from the reviewed versions; no upload")
    source = {"deploy": release, "rollback": baseline, "previous": prior}[mode]
    verify(versions[previous])
    if previous == source:
        print("Requested version is already active")
        return
    BACKUP.parent.mkdir(exist_ok=True)
    BACKUP.write_bytes(previous)
    if BACKUP.read_bytes() != previous:
        raise RuntimeError("Recovery copy verification failed")
    try:
        install(sftp, source)
        if remote_read(sftp, TARGET) != source:
            raise RuntimeError("Active module checksum mismatch")
        for attempt in range(3):
            try:
                verify(versions[source])
                return
            except (OSError, RuntimeError):
                if attempt == 2:
                    raise
                time.sleep(3)
    except Exception:
        install(sftp, previous)
        if remote_read(sftp, TARGET) != previous:
            raise RuntimeError("Restored module checksum mismatch")
        verify(versions[previous])
        print("ROLLBACK completed", flush=True)
        raise
    finally:
        try:
            sftp.remove(TARGET + ".deploying")
        except FileNotFoundError:
            pass


def main():
    parser = argparse.ArgumentParser()
    parser.add_argument("--mode", choices=("deploy", "rollback", "previous"), required=True)
    args = parser.parse_args()
    release = SOURCE.read_bytes()
    baseline = Path("grinch-baseline.php").read_bytes()
    prior = Path("grinch-previous.php").read_bytes()
    if (not release.startswith(b"<?php") or len(release) > LIMIT or VERSION not in release
            or b"odpc_grinch_public_html()" not in release
            or not all(name in release for name in ARTWORK) or hashlib.sha256(prior).hexdigest() != PREVIOUS_SHA256
            or hashlib.sha256(baseline).hexdigest() != BASELINE_SHA256):
        raise RuntimeError("Unrecognized release or recovery source")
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
            publish(sftp, release, baseline, prior, args.mode)


if __name__ == "__main__":
    main()
