"""Derive search facets and reproducible, evidence-based compatibility labels."""
import json, hashlib
from pathlib import Path
root=Path(__file__).resolve().parents[1]
def read(name):
    return json.loads((root/name).read_text(encoding='utf8'))
rows=read('quality/cases.json')
issues=read('content/issues.json')
for title,terms,hint,ids in issues:
    if not title or not hint or not terms or not ids.split() or set(ids.split())-rows.keys():
        raise ValueError('Invalid diagnostic '+title)

def group(where):
    if where.startswith('示例插件'): return '企业站示例插件'
    if where=='自定义功能插件': return where
    if '插件' in where: return '插件文件与生命周期'
    if 'functions.php' in where: return '子主题 functions.php'
    if 'wp-config' in where or '根目录' in where: return '配置与站点根目录'
    if 'JS' in where or '.js' in where: return '前端脚本'
    if '模板' in where or '.php' in where or '循环' in where: return '主题与页面模板'
    if '回调' in where or '函数' in where: return '处理函数与回调'
    return '维护与恢复流程'

def profile(key):
    row=rows[key]
    status='WP 已抽测' if row['tested'] else row['status']
    env={'PHP':'PHP 8.4 语法','JavaScript':'Node.js 语法','JSON':'JSON 解析','Shell':'sh -n 语法'}.get(row['lang'],'人工资料核对')
    if row['tested']: env='WordPress 6.8.3 · PHP 8.1 / 8.3 / 8.4'
    elif status=='浏览器模拟': env='Firefox · 模拟请求'
    def sources(k,seen):
        if k in seen: return
        seen.add(k)
        for dep in rows[k]['requires']: sources(dep,seen)
    keys=set()
    sources(key,keys)
    payload=[(k,(root/rows[k]['source']).read_text(encoding='utf8')) for k in sorted(keys)]
    return dict(where=row['where'],place=group(row['where']),status=status,env=env,record=row['record'],
        revision=hashlib.sha256(json.dumps(payload).encode()).hexdigest(),
        symptoms=' '.join(t+' '+a for t,a,_,ids in issues if key in ids.split()))
