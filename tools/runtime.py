"""Test in two disposable Playground instances. Requires wp-playground-cli in PATH."""
import argparse,re,subprocess,sys,tempfile,shutil
from plugin import root
from pathlib import Path
parser=argparse.ArgumentParser()
parser.add_argument('--php',choices=['8.1','8.3','8.4'],default='8.3')
php=parser.parse_args().php
cli=shutil.which('wp-playground-cli')
if not cli: raise SystemExit('Install @wp-playground/cli@3.1.73 for the optional integration tests.')
for script,bp,record,baseline in [('blueprint','bp','results','wordpress-results'),('business','business','business','business-results')]:
    with tempfile.TemporaryDirectory() as tmp:
        folder=Path(tmp)
        output=folder/'report'
        output.mkdir()
        subprocess.run([sys.executable,'-B',str(root/'quality'/(script+'.py'))],cwd=tmp,check=True)
        subprocess.run([cli,'run-blueprint','--wp=6.8.3','--php='+php,'--mount',str(output)+':/report','--blueprint',bp+'.json'],cwd=tmp,check=True)
        def results(path,version):
            lines=path.read_text(encoding='utf8').splitlines()
            if not lines or not lines[0].startswith(version+'.') or not lines[0].endswith(' 6.8.3'):
                raise SystemExit('Unexpected PHP or WordPress version')
            return [re.sub(r'(saved|mail) \d+$',r'\1',v) for v in lines[1:]]
        actual=results(output/record,php)
        print('Environment', (output/record).read_text(encoding='utf8').splitlines()[0],script)
        print('\n'.join(actual))
        if actual!=results(root/'quality'/(baseline+'.txt'),'8.3') or any(not r.startswith('PASS ') for r in actual):
            raise SystemExit('Runtime assertion mismatch')
