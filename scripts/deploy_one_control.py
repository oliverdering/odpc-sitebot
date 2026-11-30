"""Deploy only the one.control MU plugin using existing pinned SFTP access."""
import os
import stat
import time
from pathlib import Path
from deploy_odpc_grinch_home import HOST, USER, PIN, ROOT, paramiko, hashlib, base64, hmac, page

TARGET = ROOT + "/wp-content/mu-plugins/odpc-one-control.php"
SOURCE = Path("one-control/odpc-one-control.php")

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
    install(sftp, data)
    try:
        for attempt in range(3):
            try:
                page("")
                html = page("one-control")
                if b'class="odpc-oc"' not in html:
                    raise RuntimeError("Dashboard marker missing")
                print("PASS public dashboard and homepage")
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
