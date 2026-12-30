"""Offline round trips and compatibility checks with a fresh browser profile."""
from playwright.sync_api import sync_playwright
from pathlib import Path
import json,sys,tempfile
root=Path(sys.argv[1]).resolve()
engine=sys.argv[2]
with sync_playwright() as p, tempfile.TemporaryDirectory() as folder:
    b=getattr(p,engine).launch()
    t=b.new_page(offline=engine=='firefox',viewport={'width':390,'height':844})
    t.set_default_timeout(12000)
    errors=[]
    t.on('pageerror',lambda e:errors.append(str(e)))
    t.on('request',lambda r:errors.append(r.url) if r.url.startswith('http') else None)
    if engine=='webkit':t.route('http**',lambda r:r.abort())
    home=(root/'index.html').as_uri()
    t.goto(home)
    def button(name):t.locator('#desk').get_by_role('button',name=name,exact=True).click()
    def close():t.click('#dismiss')
    def state():return t.evaluate("JSON.parse(localStorage.getItem('wpl.personal.1'))")
    def select(key,value):t.select_option('#'+key,value)
    def hits():return t.locator('.hit').count()
    for v,n in [('WP 已抽测',63),('浏览器模拟',5),('语法通过',89),('资料核对',2)]:
        select('proof',v);assert hits()==n
    select('place','企业站示例插件');assert not hits()
    select('proof','浏览器模拟');assert hits()==5
    t.click('#reset')
    for i in range(24):
        select('issue',str(i));assert hits()>0 and t.inner_text('#diagnosis')
    select('issue','0');select('place','自定义功能插件')
    assert '13-02' in t.inner_text('.hits')
    t.click('#reset')
    t.fill('#q','收不到邮件')
    assert '13-02' in t.inner_text('.hits')
    t.locator('.hit').filter(has_text='13-02').first.click()
    card=t.locator('#case-13-02')
    def op(i):card.locator('.personal button').nth(i).click()
    op(0);op(1)
    note='<img src=x onerror=alert(1)>\n离线测试 & café'
    t.fill('#desk textarea',note);button('保存笔记')
    op(2);t.fill('#desk input','WP lab / PHP 8.3')
    t.select_option('#desk select','失败');t.fill('#desk textarea','模拟发信失败')
    button('保存实测')
    t.evaluate("Object.defineProperty(navigator,'clipboard',{value:{writeText:async s=>window.copied=s},configurable:true})")
    card.locator('[data-op=copy]').click()
    assert state()['copy'][0]['id']=='13-02'
    t.evaluate("navigator.clipboard.writeText=()=>Promise.reject();document.execCommand=()=>false")
    t.click('#case-13-03 [data-op=copy]');t.click('#manual button')
    assert len(state()['copy'])==1
    t.fill('#q','B1-03');t.locator('.hit').first.click();t.wait_for_selector('#case-B1-03')
    t.reload();t.wait_for_selector('#case-B1-03')
    t.click('#mine');assert t.inner_text('.noteText')==note and not t.locator('#desk img').count()
    button('最近浏览'); assert '13-02' in t.inner_text('#deskBody') and 'B1-03' in t.inner_text('#deskBody')
    button('复制历史');assert '13-02' in t.inner_text('#deskBody')
    button('备份')
    with t.expect_download() as download:button('导出 JSON')
    path=Path(folder)/'backup.json';download.value.save_as(path)
    raw=json.loads(path.read_text(encoding='utf8'))
    assert raw['notes']['13-02']==note and 'copy' not in raw and 'view' not in raw
    close();t.click('#coverage');assert '148' in t.inner_text('#deskBody')
    button('失败 · 1');assert hits()==1
    t.locator('.hit').first.click();op(0);op(1)
    t.fill('#desk textarea','new');button('保存笔记')
    t.click('#mine');button('备份')
    def upload(f):t.set_input_files('#desk input[type=file]',f)
    upload(dict(name='invalid.json',mimeType='application/json',buffer=b'{}'))
    t.wait_for_selector('#notice:has-text("无法导入")')
    assert state()['notes']['13-02']=='new'
    upload(path);button('合并并保留本机冲突项')
    assert state()['notes']['13-02']=='new' and state()['favorites']==['13-02']
    upload(path);t.once('dialog',lambda d:d.accept());button('全部替换')
    assert state()['notes']==raw['notes']
    close()
    t.evaluate("""()=>{const k='wpl.personal.1',d=JSON.parse(localStorage.getItem(k));
    d.tests['13-02'].rev='0'.repeat(64);localStorage.setItem(k,JSON.stringify(d))}""")
    t.reload();select('proof','个人：待复测');assert hits()==1
    t.click('#mine');button('最近浏览');t.once('dialog',lambda d:d.accept());button('清空最近浏览')
    assert not state()['view']
    close()
    t.add_init_script("Object.defineProperty(window,'localStorage',{get(){throw Error('unavailable')}})")
    t.goto(home+'?private=1');t.wait_for_selector('#storageHint')
    t.fill('#q','13-02');t.locator('.hit').first.click();op(0);t.click('#mine')
    assert '13-02' in t.inner_text('#deskBody')
    for width in [320,390,768,1440]:
        t.set_viewport_size({'width':width,'height':800})
        assert t.evaluate("document.querySelector('#desk').scrollWidth<=document.querySelector('#desk').clientWidth")
    assert not errors,errors
    print('PASS',engine,'offline personal data, filters, troubleshooting, test records, backup and fallback')
    b.close()
