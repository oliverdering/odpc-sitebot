"""Remove the retired project names from public CV PDFs and verify replacements."""
import base64
import hashlib
import hmac
from io import BytesIO
import os
import re
import secrets
from urllib.error import HTTPError
from urllib.parse import quote
from urllib.request import Request, urlopen

import fitz
import paramiko

from deploy_helpermonkey_v4 import HOST, PIN, USER

FILENAMES = ['Lebenslauf-Oliver-Dering-deutsch.pdf'] + [
    f'Lebenslauf_Oliver_Dering_{language}.pdf'
    for language in ['EN', 'FR', 'ES1', 'TR', 'ZH', 'AR', 'RU', 'Alle_Sprachen']
]
DIRECTORY = '/clickandbuilds/Dering/wp-content/uploads/2026/12'
BACKUP = '/clickandbuilds/.odpc-cv-backup-20261205'
URL = 'https://odpc.de/wp-content/uploads/2026/12/'
NAMES = re.compile(r'Bahnhof Grenzau|ATRIUM 191|Günana BSV', re.I)
TARGETS = re.compile(r'(?:[ﻭو] ?)?(?:Bahnhof Grenzau|ATRIUM 191|Günana BSV)(?:[,、] ?|(?= [ﻭو]) ?)?', re.I)


def clean_pdf(content):
    with fitz.open(stream=content, filetype='pdf') as pdf:
        if not any(NAMES.search(page.get_text()) for page in pdf):
            return content
        for page in pdf:
            for block in page.get_text('rawdict')['blocks']:
                for line in block.get('lines', []):
                    chars = [char for span in line['spans'] for char in span['chars']]
                    text = ''.join(char['c'] for char in chars)
                    for match in TARGETS.finditer(text):
                        for char in chars[match.start():match.end()]:
                            # Select each glyph by its center to preserve adjacent text and graphics.
                            x0, y0, x1, y1 = char['bbox']
                            if x1 > x0 and y1 > y0:
                                x, y = (x0 + x1) / 2, (y0 + y1) / 2
                                page.add_redact_annot(fitz.Rect(x - .02, y - .02, x + .02, y + .02), fill=False, cross_out=False)
            page.apply_redactions(images=0, graphics=0)
        if any(NAMES.search(page.get_text()) for page in pdf):
            raise RuntimeError('Project name still in PDF')
        return pdf.tobytes(garbage=4, deflate=True)


def publish(sftp):
    try:
        sftp.mkdir(BACKUP, mode=0o700)
    except OSError:
        if sftp.stat(BACKUP).st_mode & 0o077:
            raise RuntimeError('Backup directory permissions are too broad')
    if sftp.lstat(BACKUP).st_mode & 0o077:
        raise RuntimeError('Backup directory permissions are too broad')
    replacements = {}
    for filename in FILENAMES:
        current = BytesIO()
        sftp.getfo(f'{DIRECTORY}/{filename}', current, max_concurrent_prefetch_requests=32)
        original = current.getvalue()
        cleaned = clean_pdf(original)
        if cleaned != original:
            replacements[filename] = (original, cleaned)
    for filename, (original, cleaned) in replacements.items():
        key = hashlib.sha256(original).hexdigest()[:20]
        backup_file = f'{BACKUP}/{key}-{filename}'
        try:
            sftp.stat(backup_file)
        except FileNotFoundError:
            pending_backup = backup_file + '.' + secrets.token_hex(8) + '.upload'
            try:
                sftp.putfo(BytesIO(original), pending_backup, file_size=len(original), confirm=True)
                sftp.chmod(pending_backup, 0o600)
                sftp.rename(pending_backup, backup_file)
            finally:
                try:
                    sftp.remove(pending_backup)
                except FileNotFoundError:
                    pass
        path = f'{DIRECTORY}/{filename}'
        temporary = path + '.' + secrets.token_hex(8) + '.upload'
        try:
            sftp.putfo(BytesIO(cleaned), temporary, file_size=len(cleaned), confirm=True)
            uploaded = BytesIO()
            sftp.getfo(temporary, uploaded, max_concurrent_prefetch_requests=32)
            if hashlib.sha256(uploaded.getvalue()).digest() != hashlib.sha256(cleaned).digest():
                raise RuntimeError(f'Upload verification failed for {filename}')
            sftp.chmod(temporary, 0o644)
            sftp.posix_rename(temporary, path)
        finally:
            try:
                sftp.remove(temporary)
            except FileNotFoundError:
                pass
    for filename in FILENAMES:
        request = Request(URL + quote(filename) + '?odpc_cv=' + secrets.token_hex(8), headers={'Cache-Control': 'no-cache'})
        with urlopen(request, timeout=30) as response:
            data = response.read()
        with fitz.open(stream=data, filetype='pdf') as pdf:
            if any(NAMES.search(page.get_text()) for page in pdf):
                raise RuntimeError(f'Public PDF still references a project: {filename}')
        print(f'Verified public PDF: {filename}')


def archive_logo(sftp):
    directory = '/clickandbuilds/Dering/wp-content/uploads/2026/10'
    pattern = re.compile(r'atrium191-original-logo(?:-(?:[0-9]+x[0-9]+|scaled))?\.webp', re.I)
    files = sorted(name for name in sftp.listdir(directory) if pattern.fullmatch(name))
    for name in files:
        # Keep the original media recoverable outside the public WordPress root.
        sftp.rename(f'{directory}/{name}', f'{BACKUP}/{name}')
    url = 'https://odpc.de/wp-content/uploads/2026/10/atrium191-original-logo.webp'
    try:
        with urlopen(url + '?odpc_media=' + secrets.token_hex(8), timeout=30):
            raise RuntimeError('Project logo still publicly available')
    except HTTPError as error:
        if error.code not in (404, 410):
            raise
    print('Verified project logo is unavailable')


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
            sftp.get_channel().settimeout(35)
            publish(sftp)
            archive_logo(sftp)


if __name__ == '__main__':
    main()
