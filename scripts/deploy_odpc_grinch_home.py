#!/usr/bin/env python3
"""Deploy homepage-only ODPC Grinch mu-plugin with SFTP backup, rollback and HTTP checks."""
import os,base64,hashlib,hmac,time,posixpath
from pathlib import Path
from urllib.request import Request,urlopen
import paramiko
HOST="home119567219.1and1-data.host"
USER="acc1461323326"
PIN="SHA256:1gx2w8Rtv3wCgi7Jh8myf/KVd72cRQbow03UP8P095Q"
ROOT="/clickandbuilds/Dering"
SOURCE=Path("site-deploy/odpc.de/odpc-grinch-home.php")
TARGET=ROOT+"/wp-content/mu-plugins/odpc-grinch-home.php"
def page(path):
    with urlopen(Request("https://odpc.de/"+path+"?grinch_qa="+str(time.time_ns()),headers={"Cache-Control":"no-cache","User-Agent":"ODPC-Grinch-QA"}),timeout=25) as r:
        return r.status,r.read(700000).decode("utf-8","replace")
def main():
    password=os.environ.get("ODPC_SFTP_PASSWORD")
    if not password: raise RuntimeError("Missing ODPC_SFTP_PASSWORD")
    source=SOURCE.read_bytes()
    if not source.startswith(b"<?php") or len(source)>15000 or b"is_front_page()" not in source: raise RuntimeError("Unexpected source")
    baseline=page("")
    if baseline[0]!=200:raise RuntimeError("Homepage baseline not healthy")
    t=paramiko.Transport((HOST,22));t.start_client(timeout=25)
    actual="SHA256:"+base64.b64encode(hashlib.sha256(t.get_remote_server_key().asbytes()).digest()).decode().rstrip("=")
    if not hmac.compare_digest(PIN,actual):t.close();raise RuntimeError("SFTP host key mismatch")
    t.auth_password(USER,password)
    if not t.is_authenticated():t.close();raise RuntimeError("SFTP authentication failed")
    s=paramiko.SFTPClient.from_transport(t)
    previous=None
    tmp=TARGET+".deploying"
    try:
        s.stat(ROOT+"/wp-config.php")
        try:
            with s.open(TARGET,"rb") as f:previous=f.read()
        except FileNotFoundError:pass
        if previous is not None:
            Path("grinch-backups").mkdir(exist_ok=True)
            Path("grinch-backups/previous.php").write_bytes(previous)
        with s.open(tmp,"wb") as f:f.write(source)
        with s.open(tmp,"rb") as f:
            if hashlib.sha256(f.read()).digest()!=hashlib.sha256(source).digest():raise RuntimeError("Upload checksum mismatch")
        s.posix_rename(tmp,TARGET)
        try:
            for attempt in range(3):
                time.sleep(3)
                home=page("")
                sub=page("ki-mediathek/")
                if home[0]==200 and "odpc-grinch-home-script" in home[1] and sub[0]==200 and "odpc-grinch-home-script" not in sub[1]:
                    print("PASS homepage-only deployment and subpage exclusion")
                    return
            raise RuntimeError("Public homepage/subpage QA failed")
        except Exception:
            if previous is None:
                s.remove(TARGET)
            else:
                with s.open(tmp,"wb") as f:f.write(previous)
                s.posix_rename(tmp,TARGET)
            print("ROLLBACK completed")
            raise
    finally:
        try:s.remove(tmp)
        except OSError:pass
        s.close();t.close()
if __name__=="__main__":main()
