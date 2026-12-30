"""Compare reviewed diagnostics including multiplicity, ignoring line movements."""
from pathlib import Path
from collections import Counter
import json

root = Path(__file__).resolve().parents[1]

def diagnostics(data):
    for name, record in sorted(data['files'].items()):
        path = Path(name).resolve()
        lines = path.read_text(encoding='utf8').splitlines()
        for msg in record['messages']:
            if msg['type'] == 'WARNING':
                yield dict(path=path.relative_to(root).as_posix(), rule=msg['source'],
                           context=lines[msg['line']-1].strip(), message=msg['message'])

def verify(data):
    baseline = json.loads((root/'quality/reviewed-warnings.json').read_text(encoding='utf8'))
    if any(not row.get(k) for row in baseline for k in ('reason','reviewed','owner')):
        raise SystemExit('Incomplete warning review')
    def keys(rows):
        return Counter(tuple(row[k] for k in ('path','rule','context','message')) for row in rows)
    actual, approved = keys(diagnostics(data)), keys(baseline)
    if actual != approved:
        raise SystemExit(f'New or changed warnings: {actual-approved}. Retire obsolete entries: {approved-actual}')
    print('Reviewed warnings:',len(baseline),'Unreviewed: 0')
