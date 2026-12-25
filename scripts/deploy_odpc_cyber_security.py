#!/usr/bin/env python3
"""Deploy only ODPC cyber security mu-plugin with backup and public smoke test."""
import base64, hashlib, hmac, os, posixpath, stat, sys, time
from pathlib import Path
from urllib.request import Request, urlopen
import paramiko

HOST="home119567219.1and1-data.host"
USER="acc1461323326"
KEY="SHA256:1gx2w8Rtv3wCgi7Jh8myf/KVd72cRQbow03UP8P095Q"
ROOT="/clickandbuilds/Dering"
SOURCE=Path("site-deploy/odpc.de/odpc-cyber-security.php")
REMOTE=posixpath.join(ROOT,"wp-content/mu-plugins/odpc-cyber-security.php")
BACKUP=Path("odpc-cyber-security-backup/previous.php")

def smoke():
    req=Request("https://odpc.de/cyber-security-check/?odpc_cyber_check="+str(int(time.time())),headers={"User-Agent":"ODPC-Cyber-Release/1.0","Cache-Control":"no-cache"})
    with urlopen(req,timeout=35) as response:
        html=response.read().decode("utf-8","replace")
        return response.status==200 and all(x in html for x in ("id=\"odpc-cyber-security\"","51 Fragen und Antworten","ocs-controls","odpc-cyber-security-nav","odpc-appearance-switch"))

def main():
    pw=os.environ.get("ODPC_SFTP_PASSWORD")
    if not pw: raise RuntimeError("ODPC_SFTP_PASSWORD secret missing")
    if not SOURCE.is_file() or SOURCE.stat().st_size>100000: raise RuntimeError("Unexpected source")
    transport=paramiko.Transport((HOST,22))
    transport.start_client(timeout=20)
    try:
        actual="SHA256:"+base64.b64encode(hashlib.sha256(transport.get_remote_server_key().asbytes()).digest()).decode().rstrip("=")
        if not hmac.compare_digest(KEY,actual): raise RuntimeError("Host key mismatch")
        transport.auth_password(USER,pw)
        if not transport.is_authenticated(): raise RuntimeError("Authentication failed")
        sftp=paramiko.SFTPClient.from_transport(transport)
        try:
            sftp.stat(posixpath.join(ROOT,"wp-content/themes/astra/style.css"))
            exists=False
            try:
                entry=sftp.lstat(REMOTE)
                if not stat.S_ISREG(entry.st_mode) or entry.st_size>100000: raise RuntimeError("Unexpected remote file")
                BACKUP.parent.mkdir(parents=True,exist_ok=True)
                sftp.get(REMOTE,str(BACKUP));exists=True
            except FileNotFoundError: pass
            temp=REMOTE+".deploying"
            sftp.put(str(SOURCE),temp,confirm=True)
            sftp.posix_rename(temp,REMOTE)
            try:
                for i in range(5):
                    time.sleep(3)
                    try: valid = smoke()
                    except Exception: valid = False
                    if valid:
                        print("PASS: public cyber security page, 51 FAQ, self-check, navigation and appearance switch")
                        return
                raise RuntimeError("Live smoke test failed")
            except Exception:
                if exists:
                    restore=REMOTE+".rollback"
                    sftp.put(str(BACKUP),restore,confirm=True)
                    sftp.posix_rename(restore,REMOTE)
                else:sftp.remove(REMOTE)
                print("ROLLBACK completed")
                raise
        finally:sftp.close()
    finally:transport.close()

if __name__=="__main__":
    try:main()
    except Exception as e:
        print("ODPC CYBER SECURITY DEPLOY FAILED:",e,file=sys.stderr)
        sys.exit(1)
