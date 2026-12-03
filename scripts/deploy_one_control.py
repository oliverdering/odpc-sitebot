"""Deploy only the one.control MU plugin using existing pinned SFTP access."""
import os
import stat
import time
import re
import json
import urllib.request
import urllib.error
from pathlib import Path
from urllib.parse import urlsplit
from deploy_odpc_grinch_home import HOST, USER, PIN, ROOT, paramiko, hashlib, base64, hmac, page

TARGET = ROOT + "/wp-content/mu-plugins/odpc-one-control.php"
SOURCE = Path("one-control/odpc-one-control.php")

def expire_dashboard_cache(sftp):
    cache = ROOT + "/wp-content/cache/"
    for location in ("wpo-cache/odpc.de", "all", "wpfc-mobile-cache"):
        directory = cache + location + "/one-control"
        try:
            if not stat.S_ISDIR(sftp.lstat(directory).st_mode):
                raise RuntimeError("Unexpected one.control cache directory")
            entries = sftp.listdir_attr(directory)
        except FileNotFoundError:
            continue
        for entry in entries:
            if stat.S_ISREG(entry.st_mode) and re.fullmatch(
                r"index(?:[-_.][a-zA-Z0-9_-]+)*\.html(?:[._-](?:gz|gzip))?",
                entry.filename,
            ):
                try:
                    sftp.remove(directory + "/" + entry.filename)
                except FileNotFoundError:
                    pass

def verify_dashboard(version):
    url = "https://odpc.de/one-control"
    request = urllib.request.Request(url, headers={"User-Agent": "ODPC-one.control-deploy"})
    with urllib.request.urlopen(request, timeout=20) as response:
        final = urlsplit(response.url)
        if response.status != 200 or final.scheme != "https" or final.netloc != "odpc.de" or final.path != "/one-control":
            raise RuntimeError("Unexpected one.control canonical response")
        if "no-store" not in response.headers.get("Cache-Control", "").lower() or response.headers.get("wpo-cache-status", "").lower() == "cached":
            raise RuntimeError("Canonical dashboard response is cacheable or cached")
        html = response.read(3_000_000)
    if b'class="odpc-oc"' not in html or b'data-oc-version="' + version + b'"' not in html or b"</body>" not in html.lower():
        raise RuntimeError("Canonical dashboard is stale or incomplete")
    if any(marker not in html for marker in (b'oc-card-grid', b'oc-task-monitor', b'odpc-oc-operations')):
        raise RuntimeError("Canonical dashboard is missing required modules")

def install(sftp, data):
    tmp = TARGET + ".deploying"
    with sftp.open(tmp, "wb") as f:
        f.write(data)
    with sftp.open(tmp, "rb") as f:
        if f.read() != data:
            raise RuntimeError("Upload verification failed")
    sftp.posix_rename(tmp, TARGET)

def deploy(sftp):
    sftp.stat(ROOT + "/wp-config.php")
    page("")
    page("one-control")
    previous = None
    try:
        info = sftp.lstat(TARGET)
    except FileNotFoundError:
        pass
    else:
        if not stat.S_ISREG(info.st_mode) or info.st_size > 1000000:
            raise RuntimeError("Unexpected target")
        with sftp.open(TARGET, "rb") as f:
            previous = f.read()
        if b"Plugin Name: ODPC one.control" not in previous:
            raise RuntimeError("Unknown existing plugin")
        Path("one-control-backups").mkdir(exist_ok=True)
        Path("one-control-backups/previous.php").write_bytes(previous)
    data = SOURCE.read_bytes()
    version = re.search(rb"Version: ([0-9.]+)", data)
    if not version:
        raise RuntimeError("Missing version header")
    install(sftp, data)
    try:
        expire_dashboard_cache(sftp)
        for attempt in range(3):
            try:
                page("")
                verify_dashboard(version.group(1))
                verify_dashboard(version.group(1))
                with sftp.open(TARGET, "rb") as f:
                    installed = f.read()
                if installed != data:
                    raise RuntimeError("Installed file differs from source")
                url = "https://odpc.de/wp-json/one-control/v1/admin-diagnostics"
                try:
                    with urllib.request.urlopen(url, timeout=20) as response:
                        raise RuntimeError("Anonymous diagnostics unexpectedly accessible")
                except urllib.error.HTTPError as error:
                    if error.code not in (401, 403):
                        raise RuntimeError("Diagnostics authorization check failed") from error
                    payload = json.loads(error.read(65536))
                    if payload.get("code") != "rest_forbidden":
                        raise RuntimeError("Unexpected authorization response")
                print("PASS installed version " + version.group(1).decode())
                print("PASS installed SHA256 " + hashlib.sha256(installed).hexdigest())
                print("PASS anonymous diagnostics denied")
                print("PASS uncached canonical dashboard on consecutive requests and public homepage")
                return
            except (OSError, RuntimeError):
                if attempt == 2:
                    raise
                time.sleep(5)
    except Exception:
        if previous is None:
            sftp.remove(TARGET)
        else:
            install(sftp, previous)
        print("ROLLBACK completed", flush=True)
        page("")
        page("one-control")
        print("PASS rollback public health", flush=True)
        raise

def main():
    with paramiko.Transport((HOST, 22)) as transport:
        transport.start_client(timeout=25)
        actual = "SHA256:" + base64.b64encode(hashlib.sha256(
            transport.get_remote_server_key().asbytes()).digest()).decode().rstrip("=")
        if not hmac.compare_digest(PIN, actual):
            raise RuntimeError("SFTP host key mismatch")
        transport.auth_password(USER, os.environ["ODPC_SFTP_PASSWORD"])
        with paramiko.SFTPClient.from_transport(transport) as sftp:
            deploy(sftp)

if __name__ == "__main__":
    main()
