"""Provision a standalone MU-plugin secret using the existing pinned SFTP channel."""
import os
import re
import stat
from deploy_one_control import ROOT, HOST, USER, PIN, paramiko, hashlib, base64, hmac

TARGET = ROOT + "/wp-content/mu-plugins/odpc-oc-google-secret.php"
MARKER = b"ODPC ONE.CONTROL GOOGLE IMPORT SECRET"

def payload(secret):
    if not re.fullmatch(r"[A-Za-z0-9_-]{48,128}", secret):
        raise ValueError("Invalid key format; generate with secrets.token_urlsafe(48)")
    return (b"<?php\n// " + MARKER + b"\n"
            + b"defined('ABSPATH') || exit;\n"
            + b"define('ODPC_OC_GOOGLE_IMPORT_KEY', '" + secret.encode("ascii") + b"');\n")

def provision(sftp, data):
    try:
        info = sftp.lstat(TARGET)
    except FileNotFoundError:
        old = None
    else:
        if not stat.S_ISREG(info.st_mode) or info.st_size > 2048:
            raise RuntimeError("Refusing to overwrite unknown file")
        with sftp.open(TARGET, "rb") as f:
            old = f.read()
        if MARKER not in old:
            raise RuntimeError("Refusing to overwrite unrelated file")
    temp = TARGET + ".deploying"
    try:
        with sftp.open(temp, "wb") as f:
            f.write(data)
        sftp.chmod(temp, 0o600)
        with sftp.open(temp, "rb") as f:
            if f.read() != data:
                raise RuntimeError("Upload verification failed")
        sftp.posix_rename(temp, TARGET)
        with sftp.open(TARGET, "rb") as f:
            if f.read() != data:
                raise RuntimeError("Installed file verification failed")
        print("PASS dedicated key file installed; wp-config.php unchanged")
    except Exception:
        try:
            sftp.remove(temp)
        except OSError:
            pass
        raise

def main():
    data = payload(os.environ["ODPC_OC_GOOGLE_IMPORT_KEY"])
    with paramiko.Transport((HOST, 22)) as transport:
        transport.start_client(timeout=25)
        actual = "SHA256:" + base64.b64encode(hashlib.sha256(
            transport.get_remote_server_key().asbytes()).digest()).decode().rstrip("=")
        if not hmac.compare_digest(PIN, actual):
            raise RuntimeError("SFTP host key mismatch")
        transport.auth_password(USER, os.environ["ODPC_SFTP_PASSWORD"])
        with paramiko.SFTPClient.from_transport(transport) as sftp:
            sftp.stat(ROOT + "/wp-config.php")
            provision(sftp, data)

if __name__ == "__main__":
    main()
