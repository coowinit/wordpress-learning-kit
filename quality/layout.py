from playwright.sync_api import sync_playwright
from pathlib import Path
import sys
root=Path(sys.argv[1]).resolve()
with sync_playwright() as p:
 b=p.firefox.launch()
 t=b.new_page(offline=True)
 errors=[]
 t.on("pageerror",lambda e:errors.append(str(e)))
 t.on("request",lambda r:errors.append(r.url) if r.url.startswith('http') else None)
 count=0
 for page in sorted(root.glob('*.html')):
  t.goto(page.as_uri())
  t.evaluate("document.querySelectorAll('details.manual').forEach(d=>d.open=true)")
  assert t.locator("details.manual dd").count()==6*t.locator("article.code-card").count()
  for w in (320,390,768,960,1440):
   t.set_viewport_size({'width':w,'height':844})
   if t.evaluate('document.documentElement.scrollWidth')>w:errors.append([page.name,w])
  for k,code,hi in t.evaluate("""Array.from(document.querySelectorAll('.code-card'),a=>[a.id.slice(5),a.querySelector('code')?.textContent,a.querySelectorAll('.token').length])"""):
   f=next((root/'snippets').glob('*/'+k.lower()+'.*'))
   if code is not None and code!=f.read_text().rstrip():errors.append(k)
   if not hi and f.suffix not in ('.md','.txt'):errors.append('highlight '+k)
   count+=1
 print(count,errors)
 assert count==159 and not errors
