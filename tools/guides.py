"""Render case instructions and PHP source, then refresh the local catalog."""
from pathlib import Path
import html, json, re
from catalog import build

root = Path(__file__).resolve().parents[1]
entries = json.loads((root/'quality/cases.json').read_text(encoding='utf-8'))
pages = {k:Path(x['file']) for k,x in json.loads((root/'content/pages.json').read_text(encoding='utf8')).items()}

def panel(key):
    row = entries[key]
    links = '、'.join(f'<a href="{pages[k[:2]].name}#case-{k}">{k}</a>' for k in row['requires'])
    relation = row['relation'] + (' · '+links if links else '')
    values = [('放置位置',html.escape(row['where'])),('使用关系',relation),
              ('使用步骤',html.escape(row['use'])), ('验证方法',html.escape(row['verify'])),
              ('回滚方法',html.escape(row['rollback'])), ('验证记录',html.escape(row['record']))]
    dl = ''.join(f'<dt>{title}</dt><dd>{text}</dd>' for title,text in values)
    status = 'WP 已抽测' if row['tested'] else row['status']
    return ('<details class="manual"><summary><strong>使用与验证</strong>'
            f'<span>{row["relation"]}</span><span>{status}</span></summary><dl>{dl}</dl></details>')

if __name__=='__main__':
    import runpy
    runpy.run_module('build',run_name='__main__')
