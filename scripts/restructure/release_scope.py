"""Pure preflight guards for the existing AI-only voice release."""
import hashlib
import hmac
import re
VOICE_FILE = 'odpc-monkey-voice-interview.php'
def release_files(files, *, voice_only, ai_only, expected_sha):
    if not voice_only:
        return dict(files)
    if not ai_only:
        raise ValueError('Voice-only release cannot include another site')
    if not re.fullmatch(r'[0-9a-f]{64}', expected_sha or ''):
        raise ValueError('Voice-only release requires an explicit SHA-256 of the current server file')
    if VOICE_FILE not in files:
        raise ValueError('Voice module missing from release manifest')
    return {VOICE_FILE: files[VOICE_FILE]}
def verify_voice_baseline(previous, expected_sha):
    if previous is None:
        raise ValueError('Expected existing voice module; refusing to create a new server file')
    actual = hashlib.sha256(previous).hexdigest()
    if not hmac.compare_digest(actual, expected_sha):
        raise ValueError('Server voice module differs from the reviewed baseline; no upload')
    return actual
