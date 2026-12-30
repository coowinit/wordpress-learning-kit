"""Create all static pages and indexes from snippets and editorial metadata."""
from html import escape as esc
import re,json,subprocess,sys
from profiles import issues
from plugin import root,plugin
from guides import panel,entries
from catalog import build as catalog

def read(path):
    return (root/path).read_text(encoding='utf8')

pages=json.loads(read('content/pages.json'))
tech=[k for k in pages if k.isdigit()]
biz=[k for k in pages if k.startswith('B')]
shell=read('templates/page.html')
options=''.join('<optgroup label="'+title+'">'+''.join(f'<option value="{k}">{esc(pages[k]["title"])}</option>' for k in keys)+'</optgroup>' for keys,title in [(tech,'技术分类'),(biz,'业务专题')])

def link(k,current=''):
    active=' aria-current="page"' if k==current else ''
    return f'<a href="{pages[k]["file"]}"{active}>{esc(pages[k]["title"])}</a>'

def navigation(k):
    result='<div class="chapter"><details><summary>技术分类 · 20</summary><nav>'+''.join(link(j,k) for j in tech)+'</nav></details>'
    result+='<details><summary>业务专题 · 6</summary><nav>'+''.join(link(j,k) for j in biz)+'</nav></details>'
    result+=('<a href="#directory">本页目录</a><a href="#cases">直接看代码 ↓</a>' if k else '<a href="#business">企业站实战 ↓</a><a href="#lessons">基础分类 ↓</a>')
    return result+'<a href="examples/lab.html" class="lab">询盘与转化演练 →</a><a href="examples/audit.html" class="audit">产品页离线诊断 →</a></div>' 

def page(k,title,body):
    return shell.replace('{{title}}',esc(title)).replace('{{options}}',options).replace('{{navigation}}',navigation(k)).replace('{{body}}',body)

def related(k):
    row=entries[k]
    return f'<a href="{pages[k[:2]]["file"]}#case-{k}">{k} {esc(row["title"])}</a>'

def card(k):
    x=entries[k]
    raw=read(x['source']).rstrip()
    msg='请先备份并确认操作权限，核对影响范围和回滚方法。' if x['risk']=='高风险' else ''
    if k in ('05-06','15-02'):
        msg=esc(x['note']+' '+x['rollback'])
    title=f'<h3>{int(k[3:])}. {esc(x["title"])}</h3><span class="risk r{x["risk"][0]}">{x["risk"]}</span><span class="badge">{esc(x["badge"])}</span>'
    bar=f'<div class="bar"><span class="kind">{k} · {x["lang"]}</span><button data-op="source">源码</button><button data-op="link">复制链接</button>'
    if x['lang']=='Markdown':
        code='<ol class="guide">'+''.join('<li>'+esc(re.sub(r'^\d+\. ','',line))+'</li>' for line in raw.splitlines())+'</ol>'
    else:
        bar+='<button data-op="wrap" aria-pressed="false">换行</button><button data-op="lines" aria-pressed="false">行号</button>'
        if len(raw.splitlines())>18:bar+='<button data-op="fold" aria-expanded="true">收起</button>'
        bar+='<button data-op="copy">复制代码</button>'
        code='<pre class="code" tabindex="0"><code>'+esc(raw,quote=False)+'</code></pre>'
    caution=f'<p class="caution">{msg}</p>' if msg else ''
    more=''.join(related(j) for j in x['related'])
    return f'''<article class="code-card" id="case-{k}">
<div class="code-title">{title}</div>{caution}
{panel(k)}
{bar}</div>{code}
<div class="code-note">{x["note"]}<small>源文件 · {x["source"]}</small></div>
<div class="related">相关案例 {more}</div></article>'''

def grid(keys,anchor):
    return f'<section class="lesson-grid" id="{anchor}">'+''.join(f'<a class="lesson-card" href="{pages[k]["file"]}"><strong>{esc(pages[k]["title"])}</strong><span>{esc(pages[k]["desc"])}</span></a>' for k in keys)+'</section>'

def outputs():
    result={}
    business='<div id="business" class="bizhead"><h2>企业独立站实战</h2><span>6 个专题 · 34 个配套案例</span></div>'+grid(biz,'tracks')
    business+='<div class="start"><b>从一个产品开始</b><p>按 B1 至 B6 搭建测试站，或直接打开所需专题。离线查阅无需安装插件。请勿在生产站直接启用示例。</p><a href="B1-products.html">查看搭建步骤 →</a>　<a href="examples/lab.html">离线演练</a>　<a href="examples/wpl-business.zip" download>示例插件 ZIP</a></div>'
    home=read('templates/home.html').replace('{{business}}',business).replace('{{count}}',str(len(entries)))+'<h2>20 个技术分类</h2>'+grid(tech,'lessons')
    result['index.html']=page('','WordPress Practical Code Library · V2.3',home)
    md=['# V2.3 案例索引','','按编号查看配套依赖，切勿整目录加载。','']
    for k,meta in pages.items():
        keys=[j for j in entries if j.startswith(k+'-')]
        family=biz if k in biz else tech
        if k in biz:
            steps=''.join('<li>'+esc(s)+'</li>' for s in meta['steps'])
            title=esc(meta['title'])
            intro=f'''<section class="hero biz"><div class="hero-card"><h1 id="heading">{title}</h1><p>{esc(meta["desc"])}</p></div>
<div class="bizpath"><b>企业独立站 · {k[1]} / 6</b><p>示例工程　WPL Business Lab</p><a href="examples/wpl-business.zip" download>下载配套插件 ↓</a></div></section>
<section class="card exercise"><h2>操作与验收</h2><ol class="guide">{steps}</ol><p>仅限独立测试站。先在后台「插件 → 安装插件 → 上传插件」启用内层 ZIP。六个专题共用一个插件，无需重复安装。<a href="B1-products.html">产品建档步骤</a></p></section>
<section class="warning">{esc(meta["warning"])}</section>'''
            summary=''
        else:
            intro,summary=meta['intro'],meta['summary']
        toc='<section id="directory" class="card"><h2>本页目录</h2><div class="toc">'+''.join(f'<a href="#case-{j}"><b>{j}</b> {esc(entries[j]["title"])}</a>' for j in keys)+'</div></section>'
        cards='<section id="cases" class="code-grid">'+'\n'.join(map(card,keys))+'</section>'
        i=family.index(k)
        prev=link(family[i-1]) if i else '<a href="index.html">首页</a>'
        nxt=link(family[i+1]) if i+1<len(family) else '<a href="index.html">首页</a>'
        result[meta['file']]=page(k,meta['title'],intro+toc+cards+summary+f'<footer><span>← {prev}</span><span>{nxt} →</span></footer>')
        md.extend(['## '+meta['title'],''])
        for j in keys:
            row=entries[j]
            md.append(f'- [{j} {row["title"]}](../{meta["file"]}#case-{j}) · [源文件](../{row["source"]})')
        md.append('')
    views={}
    for file,html in result.items():
        nav,body=html.split('<div class="chapter">',1)[1].split('<div id="reading">',1)
        views[file]=[re.search('<title>(.*?)</title>',html)[1],'<div class="chapter">'+nav,body.split('</div><a class="up"',1)[0]]
    result['js/views.js']='window.WPViews = '+json.dumps(views,ensure_ascii=False)+';\nwindow.WPIssues = '+json.dumps(issues,ensure_ascii=False)+';\n'
    result['snippets/README.md']='\n'.join(md)
    return result

if __name__=='__main__':
    (root/'examples').mkdir(exist_ok=True)
    for name,data in outputs().items():
        (root/name).write_text(data,encoding='utf8')
    (root/'js/catalog.js').write_text(catalog(),encoding='utf8')
    (root/'examples/wpl-business.zip').write_bytes(plugin())
    subprocess.run([sys.executable,'-B','tools/check.py'],cwd=root,check=True)
