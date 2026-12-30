"""Regenerate, check, and package this library. Output is outside the source tree."""
from pathlib import Path
import subprocess,sys,argparse,tempfile,zipfile
from plugin import root,archive
parser=argparse.ArgumentParser()
parser.add_argument('--full',action='store_true',help='Require language tools and WPCS')
parser.add_argument('--browser',action='store_true',help='Require Playwright Firefox and WebKit')
parser.add_argument('--wp',action='store_true',help='Run two isolated WordPress Playground suites')
args=parser.parse_args()

def run(*argv):
    subprocess.run([sys.executable,'-B',*argv],cwd=root,check=True)

run('tools/build.py')
if args.full:
    run('tools/quality.py')
if args.wp:
    for version in ('8.1','8.3','8.4'):
        run('tools/runtime.py','--php',version)
if args.browser:
    run('quality/events.py')
    run('quality/layout.py',str(root))
    for engine in ('firefox','webkit'):
        run('quality/navigation.py',str(root),engine)
        run('quality/personal.py',str(root),engine)
        run('quality/marketing.py',engine)
        run('quality/audit.py',engine)

name='wordpress-practical-code-library-v2.3'
files={}
for path in sorted(root.rglob('*')):
    rel=path.relative_to(root)
    if not path.is_file() or path.is_symlink() or any(i in rel.parts for i in ['.git','__pycache__','vendor','node_modules','qa-local']): continue
    if len(rel.parts)==1:
        if rel.name not in ('README.md','CHANGELOG.md','LICENSE','.gitattributes','.gitignore') and rel.suffix!='.html': continue
    elif rel.parts[0] not in {'assets','examples','content','js','css','quality','snippets','templates','tools','.github'}: continue
    if path.name.startswith('.') and len(rel.parts)>1: continue
    if path.suffix not in ('.html','.php','.txt','.json','.lock','.svg','.js','.css','.md','.sh','.zip','.xml','.py','.yml') and len(rel.parts)>1: continue
    files[name+'/'+rel.as_posix()]=path.read_bytes()
target=root.parent/(name+'.zip')
with tempfile.TemporaryDirectory(dir=root.parent) as temp:
    staged=Path(temp)/target.name
    staged.write_bytes(archive(files))
    with zipfile.ZipFile(staged) as z:
        if z.testzip(): raise SystemExit('ZIP integrity error')
        z.extractall(temp)
    subprocess.run([sys.executable,'-B','tools/check.py'],cwd=Path(temp)/name,check=True)
    staged.replace(target)
print(target)
