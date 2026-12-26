"""Pure guards and runner-local snapshots; no connections or remote writes."""
import hashlib
import hmac
import json
import re
import stat
TARGETS=frozenset({'odpc-monkey-experience/guide-core.js','odpc-monkey-experience/dialog-copy.js','odpc-monkey-voice-interview.php'})
def options(args):
    if set(args)-{'--dialog-only','--include-odpc-offers','--preflight','--verify-clear-details','--verify-modal-scroll'}:
        raise ValueError('Unknown release option; refusing implicit full release')
    limited='--dialog-only' in args
    if '--verify-modal-scroll' in args and not limited:raise ValueError('Live modal acceptance requires dialog-only scope')
    if '--verify-clear-details' in args and not limited:raise ValueError('Live acceptance requires dialog-only scope')
    if '--preflight' in args and not limited:raise ValueError('Preflight requires dialog-only scope')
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


def snapshot(sftp, targets, hashes, destination):
    """Read exact reviewed targets; writes only to the runner backup directory."""
    from pathlib import Path
    if set(targets)!=TARGETS or set(hashes)!=TARGETS:raise ValueError('Invalid target set')
    report={'scope':'dialog-only','mode':'read-only-preflight','remote_writes':0,'files':{}}
    destination=Path(destination)
    for key,path in targets.items():
        info=sftp.lstat(path)
        if not stat.S_ISREG(info.st_mode) or info.st_size>100000:raise ValueError('Unsafe dialog target')
        with sftp.open(path,'rb') as f:raw=f.read(100001)
        if len(raw)>100000:raise ValueError('Oversized dialog target')
        local=destination/key;local.parent.mkdir(parents=True,exist_ok=True);local.write_bytes(raw)
        actual=hashlib.sha256(raw).hexdigest()
        report['files'][key]={'sha256':actual,'expected_sha256':hashes[key],'bytes':len(raw),'matches_reviewed_baseline':hmac.compare_digest(actual,hashes[key])}
    report['matches_reviewed_baseline']=all(f['matches_reviewed_baseline'] for f in report['files'].values())
    destination.mkdir(parents=True,exist_ok=True)
    (destination/'preflight.json').write_text(json.dumps(report,indent=2)+'\n')
    return report
