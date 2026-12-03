#!/usr/bin/env python3
"""Publish only the approved ODPC header mu-plugin; smoke test and rollback."""
import base64
import hashlib
import hmac
import os
from pathlib import Path
import posixpath
import re
import stat
import sys
import time
from urllib.request import Request, urlopen

import paramiko

HOST = "home119567219.1and1-data.host"
USER = "acc1461323326"
KEY = "SHA256:1gx2w8Rtv3wCgi7Jh8myf/KVd72cRQbow03UP8P095Q"
ROOT = "/clickandbuilds/Dering"
FILE = "odpc-premium-header.php"
SOURCE = Path("site-deploy/odpc.de") / FILE
BACKUP = Path("odpc-header-backup")
REMOTE_DIR = posixpath.join(ROOT, "wp-content", "mu-plugins")
REMOTE = posixpath.join(REMOTE_DIR, FILE)
TEMP = REMOTE + ".deploying"


def site_has_marker(fresh=True, url="https://odpc.de/"):
    url = url.rstrip("/") + "/"
    if fresh:
        url += "?odpc_header_qa=" + str(time.time_ns())
    req = Request(url, headers={"User-Agent": "ODPC-Deployment-SmokeTest/1.0", "Cache-Control": "no-cache"})
    with urlopen(req, timeout=30) as response:
        html = response.read().decode("utf-8", "replace")
    if not ("id=\"odpc-navigation\"" in html and "id=\"odpc-nav-panel\"" in html and "odpc-premium-header-style" in html):
        return False
    if 'id="odpc-header-harmony-v4"' not in html:
        return False
    nav = html.split('id="odpc-nav-panel"', 1)[1].split("</nav>", 1)[0]
    return all(item in nav for item in ("Impressum", "Datenschutz", "/impressum/", "/datenschutzerklaerung/"))


def expire_home_cache(sftp):
    """Expire generated HTML only, recursively inside known installation cache roots."""
    cache = posixpath.join(ROOT, "wp-content", "cache")
    count = 0
    visited = 0
    def walk(directory, depth=0):
        nonlocal count, visited
        if depth > 24 or visited >= 25000:
            raise RuntimeError("Cache traversal safety limit reached")
        try:
            if not stat.S_ISDIR(sftp.lstat(directory).st_mode):
                raise RuntimeError("Unexpected cache directory: " + directory)
            entries = sftp.listdir_attr(directory)
        except FileNotFoundError:
            return
        visited += 1
        for entry in entries:
            if entry.filename in (".", "..") or "/" in entry.filename:
                continue
            path = posixpath.join(directory, entry.filename)
            if stat.S_ISDIR(entry.st_mode):
                walk(path, depth + 1)
            elif stat.S_ISREG(entry.st_mode) and re.fullmatch(
                r"index(?:[-_.][a-zA-Z0-9_-]+)*\\.html(?:[._-](?:gz|gzip))?",
                entry.filename,
            ):
                try:
                    sftp.remove(path)
                    count += 1
                except FileNotFoundError:
                    pass
    for relative in ("wpo-cache/odpc.de", "all", "wpfc-mobile-cache"):
        walk(posixpath.join(cache, relative))
    print("EXPIRED generated HTML cache files across ODPC:", count)


def main():
    pw = os.environ.get("ODPC_SFTP_PASSWORD", "")
    if not pw:
        raise RuntimeError("Missing ODPC_SFTP_PASSWORD GitHub secret")
    if not SOURCE.is_file() or SOURCE.stat().st_size > 100000:
        raise RuntimeError("Expected reviewed ODPC PHP module missing or oversized")
    transport = paramiko.Transport((HOST, 22))
    transport.start_client(timeout=20)
    try:
        actual = "SHA256:" + base64.b64encode(
            hashlib.sha256(transport.get_remote_server_key().asbytes()).digest()
        ).decode().rstrip("=")
        if not hmac.compare_digest(KEY, actual):
            raise RuntimeError("IONOS host key changed; refusing deployment")
        transport.auth_password(USER, pw)
        if not transport.is_authenticated():
            raise RuntimeError("IONOS authentication refused")
        sftp = paramiko.SFTPClient.from_transport(transport)
        try:
            sftp.stat(posixpath.join(ROOT, "wp-content", "themes", "astra", "style.css"))
            try:
                sftp.stat(REMOTE_DIR)
            except FileNotFoundError:
                sftp.mkdir(REMOTE_DIR)
            BACKUP.mkdir(exist_ok=True)
            previous = BACKUP / "previous.php"
            existed = False
            try:
                entry = sftp.lstat(REMOTE)
                if not stat.S_ISREG(entry.st_mode) or entry.st_size > 100000:
                    raise RuntimeError("Unexpected existing target; refusing overwrite")
                sftp.get(REMOTE, str(previous))
                existed = True
            except FileNotFoundError:
                pass
            print("PREDEPLOY existing ODPC module:", existed)
            sftp.put(str(SOURCE), TEMP, confirm=True)
            try:
                sftp.posix_rename(TEMP, REMOTE)
            finally:
                try:
                    sftp.remove(TEMP)
                except OSError:
                    pass
            print("DEPLOYED one ODPC mu-plugin; pages/themes/database untouched")
            try:
                found = False
                for attempt in range(3):
                    time.sleep(2)
                    if site_has_marker():
                        found = True
                        break
                if not found:
                    raise RuntimeError("Live site does not expose new navigation module")
                print("LIVE SMOKE TEST PASS: new header/navigation module in public homepage HTML")
            except Exception as error:
                print("LIVE TEST FAILED:", error, "; rolling back immediately")
                if existed:
                    restore = REMOTE + ".rollback"
                    sftp.put(str(previous), restore, confirm=True)
                    sftp.posix_rename(restore, REMOTE)
                else:
                    sftp.remove(REMOTE)
                print("ROLLBACK COMPLETE")
                raise
            expire_home_cache(sftp)
            for attempt in range(3):
                if all(site_has_marker(fresh=False, url=url) for url in ("https://odpc.de/", "https://odpc.de/about-me/", "https://odpc.de/sonde/")):
                    print("LIVE CACHE CHECK PASS: canonical home, about and SONDE serve the new header")
                    break
                time.sleep(2)
            else:
                raise RuntimeError("Canonical ODPC route still serves stale HTML")

        finally:
            sftp.close()
    finally:
        transport.close()


if __name__ == "__main__":
    try:
        main()
    except Exception as error:
        print("ODPC UI DEPLOY FAILED:", error, file=sys.stderr)
        sys.exit(1)
