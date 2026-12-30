"""Run from any directory. PHP, Node, sh and PHPCS with WPCS are needed."""
from pathlib import Path
import json, os, shutil, subprocess, sys
root=Path(__file__).resolve().parents[1]

def run(*cmd):
    subprocess.run(cmd,cwd=root,check=True)

run(sys.executable,'-B','tools/check.py')
files=sorted((root/'snippets').glob('*/*.php'))
for f in files:
    result=subprocess.run(['php','-l',str(f)],capture_output=True,text=True)
    if result.returncode:
        raise SystemExit(result.stdout+result.stderr)
print(len(files),'PHP files linted')
for f in [root/'examples/audit.js',root/'examples/lab.js',*(root/'snippets').glob('*/*.js'),*(root/'js').glob('*.js')]:
    run('node','--check',str(f))
for f in (root/'snippets').glob('*/*.sh'):
    run('sh','-n',str(f))
for f in (root/'snippets').glob('*/*.json'):
    json.loads(f.read_text(encoding='utf-8'))
local=root/'quality/vendor/bin/phpcs'
tool=os.getenv('PHPCS') or (str(local) if local.exists() else shutil.which('phpcs'))
if not tool: raise SystemExit('Install the locked dependencies in quality/ with composer install')
result=subprocess.run(['php',tool,'--standard=quality/phpcs.xml','--report=json','snippets'],cwd=root,capture_output=True,text=True)
if result.returncode not in (0,1,2) or not result.stdout.startswith('{'):
    raise SystemExit(result.stdout+result.stderr or 'PHPCS could not run')
data=json.loads(result.stdout)
for name,record in sorted(data['files'].items()):
    for item in record['messages']:
        print(Path(name).name,item['line'],item['type'],item['message'])
print(data['totals'])
if data['totals']['errors'] or len(data['files'])!=len(files):
    raise SystemExit('WPCS errors or missing files')

# Check the actual bootstrap assembled from the template and the module paths.
import tempfile,zipfile
with tempfile.TemporaryDirectory() as tmp:
    launch=Path(tmp)/'wpl-business.php'
    with zipfile.ZipFile(root/'examples/wpl-business.zip') as z:
        launch.write_bytes(z.read('wpl-business/wpl-business.php'))
    run('php','-l',str(launch))
    run('php',tool,'--standard=quality/phpcs.xml',str(launch))

from warning_gate import verify
verify(data)
