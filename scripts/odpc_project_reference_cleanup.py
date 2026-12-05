"""Remove the same customer references from the ODPC KI-Orchester page."""
import base64
import hashlib
import hmac
from io import BytesIO
import os
import secrets
import stat
from urllib.request import Request, urlopen

import paramiko

from deploy_helpermonkey_v4 import HOST, PIN, USER

ORCHESTRA_OLD = (
    '<a href="https://bahnhof-grenzau.de/">Bahnhof Grenzau</a>, '
    '<a href="https://atrium191.de/">ATRIUM 191</a>, '
    '<a href="https://ra-justen.de/">Kanzlei Justen</a>, '
    '<a href="https://guenana-bsv.de/">Günana BSV</a> und '
)
ORCHESTRA_NEW = '<a href="https://ra-justen.de/">Kanzlei Justen</a> und '
BACKUP = '/clickandbuilds/.odpc-cv-backup-20261205'


def update(sftp, path, url, old, new, marker):
    if not stat.S_ISREG(sftp.lstat(path).st_mode):
        raise RuntimeError(f'Unexpected file type for {url}')
    current = BytesIO()
    sftp.getfo(path, current, max_concurrent_prefetch_requests=16)
    original = current.getvalue()
    html = original.decode('utf-8')
    if old in html:
        if html.count(old) != 1:
            raise RuntimeError(f'Could not identify a unique reference at {url}')
        name = marker + '-' + hashlib.sha256(original).hexdigest()[:20] + '.html'
        backup = f'{BACKUP}/{name}'
        try:
            sftp.stat(backup)
        except FileNotFoundError:
            with sftp.open(backup, 'wx') as saved:
                saved.write(original)
            sftp.chmod(backup, 0o600)
        temp = path + '.' + secrets.token_hex(8) + '.upload'
        try:
            updated = html.replace(old, new).encode('utf-8')
            sftp.putfo(BytesIO(updated), temp, file_size=len(updated), confirm=True)
            sftp.chmod(temp, 0o644)
            sftp.posix_rename(temp, path)
        finally:
            try:
                sftp.remove(temp)
            except FileNotFoundError:
                pass
    request = Request(url + '?odpc_references=' + secrets.token_hex(8), headers={'Cache-Control': 'no-cache'})
    with urlopen(request, timeout=30) as response:
        public = response.read().decode('utf-8')
    if old in public or (new and new not in public):
        raise RuntimeError(f'Public page still contains the original reference at {url}')
    print(f'Verified public page: {url}')


def main():
    with paramiko.Transport((HOST, 22)) as transport:
        transport.start_client(timeout=25)
        fingerprint = 'SHA256:' + base64.b64encode(
            hashlib.sha256(transport.get_remote_server_key().asbytes()).digest()
        ).decode().rstrip('=')
        if not hmac.compare_digest(fingerprint, PIN):
            raise RuntimeError('Unexpected host key')
        transport.auth_password(USER, os.environ['ODPC_SFTP_PASSWORD'])
        with paramiko.SFTPClient.from_transport(transport) as sftp:
            sftp.get_channel().settimeout(25)
            try:
                sftp.mkdir(BACKUP, mode=0o700)
            except OSError:
                pass
            if sftp.lstat(BACKUP).st_mode & 0o077:
                raise RuntimeError('Backup directory permissions are too broad')
            sftp.stat('/ai-odpc/wp-content/themes/helpermonkey-business-v34-child/style.css')
            update(sftp, '/ai-odpc/ki-orchester/index.html', 'https://ai.odpc.de/ki-orchester/',
                   ORCHESTRA_OLD, ORCHESTRA_NEW, 'ki-orchester')


if __name__ == '__main__':
    main()
