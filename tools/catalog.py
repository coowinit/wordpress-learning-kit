"""Build a classic script so file:// browsing needs no local server."""
from pathlib import Path
import re, html, json
from profiles import profile

root = Path(__file__).resolve().parents[1]
aliases = {
    "04-01":"CPT 产品中心 custom post type", "04-02":"产品分类 注册分类法 taxonomy",
    "05-04":"图片替代文本 alt", "07-01":"后台菜单 设置页面",
    "13-01":"询盘 联系我们 contact form", "13-02":"询盘 邮件发送失败 邮箱验证 表单提交",
    "13-04":"客户线索 询盘记录 留言", "13-05":"邮件发送失败", "13-06":"邮件发送失败 回复",
    "14-02":"跨站请求伪造 csrf", "17-06":"breadcrumb breadcrumbs",
    "18-01":"transients cache", "19-06":"替换网址 wp-cli 数据库",
    "20-08":"忘记密码 重置密码 登录失败 找回密码",
}
def build():
    items = []
    for page in sorted(root.glob('[0-9B]*.html')):
        body = page.read_text(encoding='utf-8')
        chapter = html.unescape(re.search(r'<h1[^>]*>(.*?)</h1>',body)[1])
        for key, card in re.findall(r'<article class="code-card" id="case-([0-9B-]+)">(.*?)</article>',body,re.S):
            def get(pattern):
                return html.unescape(re.search(pattern,card,re.S)[1])
            source = get(r'<small>源文件 · (.*?)</small>')
            items.append(dict(**profile(key),manual=re.sub('<[^>]+>', ' ', get(r'class="manual">(.*?)</details>')),id=key,chapter=chapter,page=page.name,source=source,
                title=get(r'<h3>\d+\. (.*?)</h3>'),risk=get(r'class="risk [^"]+"[^>]*>(.*?)</span>'),
                lang=get(r'class="kind">.*? · (.*?)</span>'),tags=aliases.get(key,'')+' '+get(r'class="badge">(.*?)</span>'),
                note=re.sub('<[^>]*>','',get(r'class="code-note">(.*?)<small>')),
                code=(root/source).read_text(encoding='utf-8').rstrip()))
    return 'window.WPCatalog = '+json.dumps(items,ensure_ascii=False, indent=1)+';\n'
if __name__=='__main__':
    (root/'js/catalog.js').write_text(build(),encoding='utf-8')
