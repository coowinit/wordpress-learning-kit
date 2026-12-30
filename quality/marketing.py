"""Run locally with Playwright. All endpoints are mocks, no customer data."""
from pathlib import Path
from playwright.sync_api import sync_playwright
import sys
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
    t.goto((root/'examples/lab.html').as_uri())
    for width in (320,390,768,1440):
        t.set_viewport_size({'width':width,'height':810})
        assert t.evaluate('document.documentElement.scrollWidth')<=width
    t.click('#save')
    assert t.inner_text('#counts')=='dataLayer 0 · GA4 0 · Meta 0'
    t.check('[data-wpl-ads]')
    t.click('#save')
    assert t.inner_text('#counts')=='dataLayer 0 · GA4 0 · Meta 1'
    t.check('[data-wpl-consent]');t.check('#crm');t.click('#fail')
    assert t.locator('#leads option').count()==2
    t.click('#save');t.click('#again')
    assert t.inner_text('#counts')=='dataLayer 1 · GA4 1 · Meta 2'
    assert 'demo@example' not in t.inner_text('#log') and 'eventID' in t.inner_text('#log')
    t.select_option('#stage',label='已报价');t.click('#update')
    assert 'quoted' in t.inner_text('#payload')
    t.select_option('#response',index=1)
    for i in range(3):t.click('#send')
    assert '失败' in t.inner_text('#sync')
    t.click('#retry');t.select_option('#response',index=0);t.click('#send')
    assert '已受理' in t.inner_text('#sync')
    t.uncheck('[data-wpl-consent]');t.uncheck('[data-wpl-ads]');t.click('#click')
    assert t.inner_text('#counts')=='dataLayer 1 · GA4 1 · Meta 2'
    def land(src):
        t.goto((root/'index.html').as_uri()+'?utm_source='+src+'&utm_campaign=decking&utm_content=private')
        t.set_content('<input type="checkbox" data-wpl-consent><input type="checkbox" data-wpl-ads><form class="wpl-lead"><button>send</button><p role="status"></p></form>')
        t.evaluate("""()=>{
         window.dataLayer=[]; window.ga=[]; window.meta=[];
         window.WPLChannels={ga4:'G-TEST',pixel:'123'};
         window.gtag=(...args)=>ga.push(args);window.fbq=(...args)=>meta.push(args);
         window.fetch=async (url,o)=>{window.sent=Object.fromEntries(o.body);return {ok:true,json:async()=>({success:true,data:{event_id:'12345678-1234-1234-1234-123456789abc',product:12,intent:'quote',email:'demo@example.org'}})}};
        }""")
        for f in sorted((root/'snippets').glob('B*/*.js')):t.add_script_tag(path=str(f))
    land('facebook');t.check('[data-wpl-consent]')
    land('google');assert t.is_checked('[data-wpl-consent]') and not t.is_checked('[data-wpl-ads]')
    t.click('button')
    assert t.evaluate("sent.first_utm_source==='facebook' && sent.last_utm_source==='google' && !sent.utm_content")
    assert t.evaluate("ga.length===1 && !meta.length && !JSON.stringify(ga).includes('example.org')")
    t.uncheck('[data-wpl-consent]')
    assert t.evaluate("!sessionStorage.getItem('wpl.touch.v2') && !Object.keys(wplContext()).length")
    assert not errors,errors
    print('PASS',engine,'offline desk, retries, separate consent, GA4/Meta, deduplication, session attribution and withdrawal')
    browser.close()
