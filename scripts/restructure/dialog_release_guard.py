"""Preflight for the existing uploader; no connections or writes in this module."""
import hashlib
import hmac
import json
import re
import stat
TARGETS=frozenset({'odpc-monkey-experience/guide-core.js','odpc-monkey-experience/dialog-copy.js','odpc-monkey-voice-interview.php'})
def options(args):
    if set(args)-{'--dialog-only','--include-odpc-offers'}:
        raise ValueError('Unknown release option; refusing implicit full release')
    limited='--dialog-only' in args
    if limited and '--include-odpc-offers' in args:
        raise ValueError('Dialog release cannot include another site')
    return limited, '--include-odpc-offers' not in args

def manifest(files, raw):
    hashes=json.loads(raw)
    if set(hashes)!=TARGETS or not all(isinstance(v,str) and re.fullmatch('[0-9a-f]{64}',v) for v in hashes.values()):
        raise ValueError('Exactly three reviewed baseline hashes required')
    if not TARGETS<=files.keys():raise ValueError('Dialog source missing')
    return {k:files[k] for k in sorted(TARGETS)},hashes

def verify(data, expected):
    if data is None or not hmac.compare_digest(hashlib.sha256(data).hexdigest(),expected):
        raise ValueError('Live dialog differs from reviewed baseline; no release')

def preflight(sftp, targets, hashes):
    if set(targets)!=TARGETS or set(hashes)!=TARGETS:raise ValueError('Invalid target set')
    previous={}
    for key,path in targets.items():
        info=sftp.lstat(path)
        if not stat.S_ISREG(info.st_mode) or info.st_size>100000:raise ValueError('Unsafe dialog target')
        with sftp.open(path,'rb') as f:raw=f.read(100001)
        if len(raw)>100000:raise ValueError('Oversized dialog target')
        verify(raw,hashes[key]);previous[key]=raw
    return previous
