"""Browser-only tests with synthetic requests, no external adapter."""
from pathlib import Path
from playwright.sync_api import sync_playwright
root=Path(__file__).resolve().parents[1]
with sync_playwright() as pw:
    browser=pw.firefox.launch()
    page=browser.new_page(offline=True)
    page.goto((root/'index.html').as_uri()+'?utm_source=facebook&utm_medium=cpc&utm_campaign=decking&utm_content=hidden')
    page.set_content('''<input type="checkbox" data-wpl-consent>
      <form class="wpl-lead"><button>Save</button><p role="status"></p></form>
      <a href="mailto:test@example.org">Email</a>''')
    page.evaluate("""() => {
      window.dataLayer=[];
      document.addEventListener('click',e=>{if(e.target.matches('a')) e.preventDefault()});
      window.ok=false;
      window.fetch=async()=>({ok:window.ok,json:async()=>({success:window.ok,data:{
        event_id:'12345678-1234-1234-1234-123456789abc',product:1,intent:'dealer',email:'test@example.org'
      }})});
    }""")
    for path in sorted((root/'snippets').glob('B*/*.js')):
        page.add_script_tag(path=str(path))
    page.click('a')
    assert page.evaluate('dataLayer.length')==0
    page.check('input')
    page.click('a')
    assert page.evaluate('dataLayer[0].utm_campaign')=='decking'
    assert 'hidden' not in page.evaluate('JSON.stringify(dataLayer)')
    assert page.evaluate('dataLayer[0].channel')=='email'
    page.click('button')
    assert page.evaluate('dataLayer.length')==1
    page.evaluate('window.ok=true')
    page.click('button')
    page.click('button')
    assert page.evaluate('dataLayer.length')==2
    assert page.evaluate('dataLayer[1].event')=='generate_lead'
    assert 'example.org' not in page.evaluate('JSON.stringify(dataLayer)')
    page.uncheck('input')
    page.click('a')
    assert page.evaluate('dataLayer.length')==2
    print('PASS B2-04 form and B4-02/03/04 opt-in, click, failure, duplicate ID, field filtering, withdrawal')
    browser.close()
