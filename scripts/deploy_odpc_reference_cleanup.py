"""Apply the ODPC WordPress reference cleanup using the existing SFTP release channel."""
import base64
import hashlib
import hmac
import json
import os
from pathlib import Path
import secrets
from urllib.request import Request, urlopen

import paramiko

from deploy_helpermonkey_v4 import HOST, PIN, USER

ROOT = '/clickandbuilds/Dering'
SITE = 'https://odpc.de'


def main():
    token = secrets.token_hex(32)
    route = '/odpc-maintenance-' + secrets.token_hex(20) + '.php'
    expires_at = __import__('time').time_ns() // 1_000_000_000 + 300
    guard = hashlib.sha256(token.encode()).hexdigest()
    library = Path(__file__).with_name('odpc_reference_cleanup.php').read_text()
    script = library + f"""
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST' || time() > {expires_at} ||
    !hash_equals('{guard}', hash('sha256', $_SERVER['HTTP_X_ODPC_MAINTENANCE'] ?? ''))) {{
    http_response_code(404);
    exit;
}}
define('DONOTCACHEPAGE', true);
require __DIR__ . '/wp-load.php';
header('Cache-Control: no-store');
header('Content-Type: application/json');
echo wp_json_encode(odpc_reference_apply(), JSON_THROW_ON_ERROR);
"""
    with paramiko.Transport((HOST, 22)) as transport:
        transport.start_client(timeout=25)
        fingerprint = 'SHA256:' + base64.b64encode(
            hashlib.sha256(transport.get_remote_server_key().asbytes()).digest()
        ).decode().rstrip('=')
        if not hmac.compare_digest(fingerprint, PIN):
            raise RuntimeError('Unexpected host key')
        transport.auth_password(USER, os.environ['ODPC_SFTP_PASSWORD'])
        with paramiko.SFTPClient.from_transport(transport) as sftp:
            sftp.stat(ROOT + '/wp-config.php')
            remote = ROOT + route
            with sftp.open(remote, 'wx') as file:
                file.write(script)
            try:
                sftp.chmod(remote, 0o644)
                request = Request(SITE + route, data=b'', headers={'X-ODPC-Maintenance': token}, method='POST')
                with urlopen(request, timeout=100) as response:
                    result = json.load(response)
                print(json.dumps(result, ensure_ascii=False))
            finally:
                sftp.remove(remote)


if __name__ == '__main__':
    main()
