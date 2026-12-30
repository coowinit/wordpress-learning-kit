"""Verify the standalone audit with untrusted local samples, without contacting sites."""
from playwright.sync_api import sync_playwright
from pathlib import Path
import sys,json
root=Path(__file__).resolve().parents[1]
engine=sys.argv[1]
with sync_playwright() as pw:
    browser=getattr(pw,engine).launch()
    t=browser.new_page(offline=engine=='firefox')
    t.set_default_timeout(9000)
    errors=[]
    t.on('pageerror',lambda e:errors.append(str(e)))
    t.on('request',lambda r:errors.append(r.url) if r.url.startswith('http') else None)
    t.route('http**',lambda r:r.abort())
    t.goto((root/'examples/audit.html').as_uri())
    t.click('#demo')
    assert '缺少指回' in t.inner_text('#cards')
    t.locator('#listing button').last.click()
    t.fill('#htmlInput',t.input_value('#htmlInput').replace('</head>','<link rel="alternate" hreflang="en-US" href="https://example.org/us/vista/"></head>'))
    t.click('#run');t.locator('#listing button').first.click()
    assert '缺少指回' not in t.inner_text('#cards')
    for k,v in [('lcp','2.5'),('inp','250'),('cls','0.3')]:t.fill('#'+k,v)
    t.click('#metrics');assert 'LCP 良好 · INP 需改进 · CLS 较差' in t.inner_text('#vitals')
    t.click('#new');t.fill('#url','https://example.org/pl/')
    sample='<html lang="pl-PL"><head><meta name="robots" content="noindex"><script type="application/ld+json">{</script><script src="https://example.org/ignore"></script></head><body><img src="https://example.org/a" onerror="window.evil=1"><iframe src="https://example.org/ignore"></iframe><script>window.evil=1</script></body></html>'
    t.set_input_files('#file',dict(name='pl.html',mimeType='text/html',buffer=sample.encode()))
    t.wait_for_selector('#message:has-text("已读取")')
    t.click('#run')
    assert '禁止索引' in t.inner_text('#cards') and '无法解析' in t.inner_text('#cards')
    assert not t.evaluate('window.evil')
    for width in (320,390,768,960,1440):
        t.set_viewport_size({'width':width,'height':800})
        assert t.evaluate('document.documentElement.scrollWidth')<=width
    for op in ['download','copy']:
        with t.expect_download() as item:t.click('#'+op)
        text=item.value.path().read_text(encoding='utf8')
        assert 'window.evil' not in text and '禁止索引' in text
        if op=='download':assert len(json.loads(text))==3
    t.click('#remove');assert t.locator('#listing button').count()==2
    assert not errors,errors
    print('PASS',engine,'offline SEO audit, reciprocal links, HTML import, metrics, export, inert scripts')
    browser.close()
