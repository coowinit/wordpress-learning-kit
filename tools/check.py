"""Run from the extracted library with Python 3.9+."""
import html
import re
from pathlib import Path
from urllib.parse import urlsplit

root = Path(__file__).resolve().parents[1]
seen = set()
links = 0
pages = sorted(root.glob('*.html'))
for page in pages:
    body = page.read_text(encoding='utf-8')
    for value in re.findall(r'<(?:a|link|img|script) [^>]*?(?:href|src)="([^"]+)"', body):
        u = urlsplit(value)
        if u.scheme:
            continue
        target = root / u.path if u.path else page
        if not target.is_file() or (u.fragment and f'id="{u.fragment}"' not in target.read_text(encoding='utf-8')):
            raise SystemExit(f'{page.name}: {value}')
        links += 1
    for key, card in re.findall(r'<article class="code-card" id="case-([0-9B-]+)">(.*?)</article>', body, re.S):
        source = root / re.search(r'<small>源文件 · (.*?)</small>', card)[1]
        code = re.search(r'<pre class="code"[^>]*><code>(.*?)</code></pre>', card, re.S)
        if code:
            content = html.unescape(code[1])
        else:
            items = re.findall('<li>(.*?)</li>', card, re.S)
            content = '\n'.join(f'{i}. {html.unescape(item)}' for i, item in enumerate(items, 1))
        if source in seen or key.lower() != source.stem or content.strip() != source.read_text(encoding='utf-8').strip():
            raise SystemExit(f'{page.name}: {key} source mismatch')
        seen.add(source)
sources = set((root / 'snippets').glob('*/*.*'))
if len(pages) != 27 or len(seen) != 159 or seen != sources:
    raise SystemExit('Check page count, cases and orphan files.')
from catalog import build
if build() != (root/'js/catalog.js').read_text(encoding='utf-8'):
    raise SystemExit("Search index mismatch. Run python3 tools/catalog.py.")
print(f'OK: {len(pages)} pages, {len(seen)} cases, {links} local references')

from guides import panel, entries
from hashlib import sha256
import json

def require(ok, message):
    if not ok:
        raise SystemExit(message)

ids=set()
for page in pages:
    data=page.read_text(encoding='utf-8')
    anchors=re.findall(r'\sid="([^"]+)"',data)
    require(len(anchors)==len(set(anchors)),f'Duplicate id: {page}')
    for key,body in re.findall(r'<article class="code-card" id="case-([0-9B-]+)">(.*?)</article>',data,re.S):
        require(key not in ids and key[:2]==page.name[:2] and key in entries,key)
        ids.add(key)
        row=entries[key]
        require(all(row[k].strip() for k in ('where','use','verify','rollback','relation','record')),key)
        require(set(row['requires'])<=entries.keys() and key not in row['requires'],key)
        require(panel(key) in body,'Guide mismatch: '+key)
        require(f'href="#case-{key}"' in data,'TOC mismatch: '+key)
        require('class="related"' in body,key)
        require(not re.search(r'<(?:script|img|link)\b[^>]*(?:src|href)="(?:https?:)?//',data),'Remote asset')
require(ids==set(entries),'Unmatched case numbers')
for f in [root/'README.md',root/'snippets/README.md',root/'CHANGELOG.md',root/'quality/REPORT.md']:
    for target in re.findall(r'\]\(([^)]+)\)',f.read_text(encoding='utf-8')):
        url=urlsplit(target)
        if url.scheme: continue
        path=f.parent/url.path
        require(path.exists() and (not url.fragment or f'id="{url.fragment}"' in path.read_text(encoding='utf-8')),target)
for f in (root/'css').glob('*.css'):
    for url in re.findall(r'url\([\'"]?([^\'")]+)',f.read_text(encoding='utf-8')):
        require(url.startswith('data:') or (f.parent/url).is_file(),url)
report=(root/'quality/wordpress-results.txt').read_text(encoding='utf-8')
report+='\n'+(root/'quality/business-results.txt').read_text(encoding='utf-8')
require('FAIL ' not in report and set(re.findall(r'PASS ([B0-9]\d-\d\d)',report))=={k for k in entries if entries[k]['tested']},'Runtime status mismatch')
checksums=json.loads((root/'quality/tested-source.json').read_text(encoding='utf-8'))
require(set(checksums)=={k for k in entries if entries[k]['tested']},'Runtime snapshot coverage mismatch')
for f in seen:
    if f.stem.upper() in checksums:
        require(sha256(f.read_text(encoding='utf-8').encode()).hexdigest()==checksums[f.stem.upper()],f'Retest {f.stem} before claiming it passed')
print('OK: case guides, dependencies, local Markdown links and runtime snapshots')

from build import outputs
from plugin import plugin
for name,data in outputs().items():
    require((root/name).read_text(encoding='utf8')==data,'Regenerate '+name)
from io import BytesIO
from zipfile import ZipFile
with ZipFile(root/'examples/wpl-business.zip') as actual, ZipFile(BytesIO(plugin())) as expected:
    require(sorted(actual.namelist())==sorted(expected.namelist()), 'Plugin module list mismatch')
    for name in expected.namelist():
        require(actual.read(name).replace(b'\r\n',b'\n')==expected.read(name).replace(b'\r\n',b'\n'),'Plugin source mismatch: '+name)
print('OK: pages and plugin generated from current inputs')

assets=json.loads((root/'quality/tested-assets.json').read_text(encoding='utf8'))
expected_assets={p.relative_to(root).as_posix() for p in (root/'snippets').glob('B*/*.js')}
expected_assets.update(['templates/wpl-business.php','quality/audit.py','examples/audit.html','examples/audit.js','quality/events.py','quality/marketing.py','examples/lab.html','examples/lab.js','quality/business.py','quality/blueprint.py'])
require(set(assets)==expected_assets,'Asset test coverage mismatch')
for path,digest in assets.items():
    require(sha256((root/path).read_text(encoding='utf8').encode()).hexdigest()==digest,'Retest '+path)

from profiles import profile,issues
from collections import Counter
baseline=[]
for test in ('wordpress','business'):
    lines=(root/'quality'/(test+'-results.txt')).read_text(encoding='utf8').splitlines()
    require(lines[0]=='8.3.38 6.8.3' and all(line.startswith('PASS ') for line in lines[1:]),'Invalid test report')
    baseline.extend(re.sub(r'(saved|mail) [0-9]+$',r'\1',line) for line in lines[1:])
require(len(baseline)==120,'Unexpected assertion count')
for name,version in [('php81','8.1.34'),('php84','8.4.29')]:
    lines=(root/'quality'/(name+'-results.txt')).read_text(encoding='utf8').splitlines()
    require([v for v in lines if v.startswith('Environment ')]==[f'Environment {version} 6.8.3 {test}' for test in ('blueprint','business')],name+' environments')
    require([v for v in lines if not v.startswith('Environment ')]==baseline,name+' matrix mismatch')
summary=Counter(profile(k)['status'] for k in entries)
require(summary=={'WP 已抽测':63,'浏览器模拟':5,'语法通过':89,'资料核对':2},'Review project coverage')
require(len(issues)==24 and len({i[0] for i in issues})==24,'Diagnostic count or names')
print('OK: 24 diagnostic paths, 159 status labels, 120 assertions x 3 PHP versions')
