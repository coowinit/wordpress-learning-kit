'use strict';
(() => {
  const $=s=>document.querySelector(s);
  const el=(tag,text,cls='')=>{const node=document.createElement(tag);node.textContent=text;node.className=cls;return node;};
  const pages=new Map();
  const metrics=[['lcp',2.5,4,'优先检查首屏图片与服务器响应'],['inp',200,500,'拆分长任务，减少交互时脚本开销'],['cls',0.1,0.25,'为图片、广告及嵌入内容预留空间']];
  let current='';
  function urlOf(s){
    try{
      const u=new URL(s);
      if(!['https:','http:'].includes(u.protocol)||u.username||u.password||u.hash)return '';
      return u.href;
    }catch{return '';}
  }
  function analyze(url,source){
    // Parse into an inert detached document. Never insert imported nodes into the page.
    const doc=new DOMParser().parseFromString(source,'text/html');
    const all=q=>Array.from(doc.querySelectorAll(q));
    const attr=(q,name)=>all(q).map(n=>(n.getAttribute(name)||'').trim());
    const lang=doc.documentElement.lang.trim();
    const issues=[],alternates=[];
    const flag=(group,msg)=>issues.push({group,msg});
    const seo=msg=>flag('SEO',msg), schema=msg=>flag('结构化数据',msg);
    const local=msg=>flag('多语言',msg), perf=msg=>flag('性能',msg);
    const title=doc.title.trim(), desc=attr('meta[name="description" i]','content');
    const canonical=attr('link[rel~="canonical" i]','href');
    if(!title || all('title').length!==1)seo('保留一个非空 title。');
    if(desc.length!==1||!desc[0])seo('核对 description，缺少、重复或为空。');
    if(canonical.length!==1||urlOf(canonical[0])!==url)seo('核对唯一、绝对且自指的 canonical，检查是否误指其他市场。');
    if(all('h1').length!==1||!doc.querySelector('h1')?.textContent.trim())seo('核对产品主标题 H1 的内容和数量。');
    if(attr('meta[name="robots" i],meta[name="googlebot" i]','content').some(v=>/\b(noindex|none)\b/i.test(v)))seo('存在禁止索引指令。检查是否为预期配置。');
    for(const key of ['og:title','og:url','og:description','og:image','twitter:card']){
      const v=attr('meta[property="'+key+'"],meta[name="'+key+'"]','content');
      if(!v[0]||v.length>1)seo('核对分享标签 '+key+' 的缺失或重复。');
      else if(key==='og:url' && urlOf(v[0])!==url)seo('分享地址与提交网址不同。');
    }
    if(!lang)local('缺少 HTML lang 属性。');
    const seen=new Set();
    for(const link of all('link[rel~="alternate" i][hreflang]')){
      const code=link.hreflang.trim().toLowerCase(),target=urlOf(link.getAttribute('href'));
      if(seen.has(code))local('重复 hreflang：'+code);
      seen.add(code);
      try{if(code!=='x-default')Intl.getCanonicalLocales(code);}catch{local('检查语言代码：'+code);}
      if(!target)local('请为 '+code+' 提供不含片段的绝对网址。');
      else alternates.push({code,target});
    }
    if(!alternates.some(v=>v.code===lang.toLowerCase()&&v.target===url))local('当前语言缺少自指链接，或与 HTML lang 不一致。');
    const nodes=[];
    for(const block of all('script[type="application/ld+json" i]')){
      try {
        const parsed=JSON.parse(block.textContent);
        for(const obj of [parsed].flat()){
          if(obj && typeof obj==='object')nodes.push(obj,...(Array.isArray(obj['@graph'])?obj['@graph']:[]));
        }
      } catch {schema('JSON-LD 无法解析，请检查引号、逗号及截断内容。');}
    }
    const types=kind=>nodes.filter(n=>[n?.['@type']].flat().includes(kind));
    for(const kind of ['Organization','Product','WebPage','BreadcrumbList']){
      const matches=types(kind);
      if(matches.length!==1)schema(kind+' 节点数 '+matches.length+'，请核对主题与插件输出。');
    }
    const product=types('Product')[0],page=types('WebPage')[0];
    if(product){
      for(const k of ['name','sku','image','description'])if(!product[k])schema('Product 缺少 '+k+'，请与可见产品资料核对。');
      if(product.url && urlOf(product.url)!==url)schema('Product.url 与当前地址不一致。');
    }
    if(page?.inLanguage && String(page.inLanguage).toLowerCase()!==lang.toLowerCase())local('WebPage.inLanguage 与 lang 不一致。');
    for(const [key,kind] of [['mainEntity','Product'],['publisher','Organization'],['breadcrumb','BreadcrumbList']]){
      if(page && (!page[key]?.['@id'] || page[key]['@id']!==types(kind)[0]?.['@id']))schema('核对 WebPage.'+key+' 指向的 '+kind+' 编号。');
    }
    const trail=types('BreadcrumbList')[0];
    if(trail && (!Array.isArray(trail.itemListElement)||!trail.itemListElement.length||trail.itemListElement.some((v,i)=>!v?.name||v.position!==i+1)))schema('面包屑应有名称和连续的 position。');
    const imgs=all('img'), scripts=all('script[src]');
    const missing=imgs.filter(n=>!n.width||!n.height).length;
    if(missing)perf(missing+' 张图片未声明完整尺寸，请核对 CSS 是否已预留空间。');
    const alt=imgs.filter(n=>!n.hasAttribute('alt')).length;
    if(alt)seo(alt+' 张图片缺少 alt 属性，请区分装饰图和产品图。');
    if(all('img[fetchpriority="high" i]').length>1)perf('多张图片同时为高优先级，请核对首屏主图。');
    if(all('img[loading="lazy" i][fetchpriority="high" i]').length)perf('高优先级图片同时设置了懒加载。');
    const blocking=all('head script[src]:not([async]):not([defer]):not([type="module" i])').length;
    if(blocking)perf('发现 '+blocking+' 个可能阻塞解析的头部脚本，检查依赖和加载顺序。');
    return {url,lang,title,description:desc[0]||'',canonical:canonical[0]||'',alternates,images:imgs.length,scripts:scripts.length,bytes:new Blob([source]).size,issues,metrics:{}};
  }
  function report(page){
    const issues=[...page.issues];
    const push=(group,msg)=>issues.push({group,msg});
    for(const {code,target} of page.alternates){
      if(code==='x-default'||target===page.url)continue;
      const peer=pages.get(target)?.result;
      if(!peer){push('待验证','未导入 '+code+' 的源文件，无法核对回链。');continue;}
      if(peer.lang.toLowerCase()!==code)push('多语言',code+' 与目标页面语言不符。');
      if(!peer.alternates.some(v=>v.target===page.url&&v.code===page.lang.toLowerCase()))push('多语言',code+' 缺少指回本页的链接。');
    }
    for(const {result:peer} of pages.values()){
      if(peer.url===page.url)continue;
      if(page.title && page.title===peer.title)push('SEO','标题与 '+peer.url+' 完全相同，请复核。');
      if(page.description && page.description===peer.description)push('SEO','描述与 '+peer.url+' 完全相同，请复核。');
    }
    for(const [id,good,poor,tip] of metrics){
      const v=page.metrics[id];
      if(v>good)push('性能',id.toUpperCase()+(v>poor?' 较差':' 需改进')+'，'+tip+'。');
    }
    return {...page,issues};
  }
  function render(){
    const list=$('#listing'),cards=$('#cards'),stats=$('#stats');
    list.replaceChildren();cards.replaceChildren();stats.replaceChildren();
    const rows=Array.from(pages.values(),v=>report(v.result));
    for(const [i,row] of rows.entries()){
      const btn=el('button',(i+1)+' · '+(row.lang||'未标注')+' · '+row.issues.length+' 项',current===row.url?'chosen':'');
      btn.title=row.url;btn.onclick=()=>edit(row.url);list.append(btn);
    }
    for(const text of [rows.length+' 页',rows.reduce((s,r)=>s+r.issues.length,0)+' 项复核',new Set(rows.map(x=>x.lang).filter(Boolean)).size+' 种语言标记'])stats.append(el('span',text));
    const row=rows.find(r=>r.url===current);
    $('#remove').hidden=!row;$('#run').textContent=row?'更新并检查':'添加并检查';
    $('#current').textContent=row?row.url+' · HTML '+(row.bytes/1024).toFixed(1)+' KB · '+row.images+' 图 · '+row.scripts+' 个外部脚本':'请添加页面，或选择已导入的页面。';
    $('#vitals').textContent=metrics.map(([k,a,b])=>k.toUpperCase()+' '+(row?.metrics[k]===undefined?'未提供':row.metrics[k]<=a?'良好':row.metrics[k]<=b?'需改进':'较差')).join(' · ');
    if(!row)return;
    for(const [category,id] of Object.entries({'SEO':'B3-05','结构化数据':'B3-06','多语言':'B5-06','性能':'B6-06','待验证':'B5-03'})){
      const group=row.issues.filter(i=>i.group===category);
      if(!group.length && category==='待验证')continue;
      const unit=el('div','','unit'),link=el('a','查看 '+id);
      link.href='../index.html#case-'+id;
      unit.append(el('b',category+' · '+group.length+'　'),link);
      if(!group.length)unit.append(el('p','本组静态规则未发现异常。','ok'));
      for(const item of group)unit.append(el('p','• '+item.msg,'flag'));
      cards.append(unit);
    }
  }
  function edit(url=''){
    current=url;
    const page=pages.get(url);
    $('#url').value=url;$('#htmlInput').value=page?.source||'';$('#file').value='';$('#message').textContent='';
    for(const [key] of metrics)$('#'+key).value=page?.result.metrics[key]??'';
    render();
  }
  function message(s){$('#message').textContent=s;}
  function values(){
    const out={};
    for(const [id] of metrics){
      const input=$('#'+id);
      if(input.validity.badInput || input.valueAsNumber<0)throw Error('指标应为非负数字。');
      if(input.value!=='')out[id]=input.valueAsNumber;
    }
    return out;
  }
  $('#run').onclick=()=>{
    const url=urlOf($('#url').value),source=$('#htmlInput').value;
    if(!url||!source.trim())return message('请提供有效的 HTTP(S) 原地址和 HTML 源码，不含锚点或账号。');
    if(new Blob([source]).size>2000000)return message('单页不可超过 2 MB。');
    if(current!==url && pages.has(url))return message('地址已存在，请选择对应页面后修改。');
    if(!current&&pages.size>=20)return message('本次最多导入 20 页。');
    try{
      const result=analyze(url,source);result.metrics=values();
      if(current && current!==url)pages.delete(current);
      pages.set(url,{source,result});edit(url);
    }catch(e){message('未更新。'+e.message);}
  };
  $('#metrics').onclick=()=>{
    if(!current)return $('#vitals').textContent='请先添加页面。';
    try{pages.get(current).result.metrics=values();render();}catch(e){$('#vitals').textContent=e.message;}
  };
  $('#new').onclick=()=>edit();
  $('#remove').onclick=()=>{pages.delete(current);edit(pages.keys().next().value);};
  $('#clear').onclick=()=>{if(!pages.size||confirm('清空全部页面与指标？')){pages.clear();edit();}};
  $('#file').onchange=async e=>{
    const file=e.target.files[0];if(!file)return;
    if(file.size>2000000)return message('单页不可超过 2 MB。');
    try{$('#htmlInput').value=await file.text();message('已读取，请核对地址后点击检查。');}catch{message('无法读取文件。');}
  };
  function download(json){
    if(!pages.size)return message('请先添加页面。');
    const rows=Array.from(pages.values(),v=>report(v.result));
    const text=json?JSON.stringify(rows,null,2):rows.map(p=>p.url+'\n'+p.issues.map(i=>'['+i.group+'] '+i.msg).join('\n')).join('\n\n');
    const a=el('a','');a.download='WPL-audit.'+(json?'json':'txt');
    a.href=URL.createObjectURL(new Blob([text],{type:json?'application/json':'text/plain;charset=utf-8'}));document.body.append(a);a.click();a.remove();setTimeout(()=>URL.revokeObjectURL(a.href),30000);
  }
  $('#download').onclick=()=>download(true);$('#copy').onclick=()=>download(false);
  $('#demo').onclick=()=>{
    if(pages.size&&!confirm('替换当前页面列表为两个示例？'))return;
    pages.clear();
    for(const de of [false,true]){
      const url='https://example.org/'+(de?'de':'us')+'/vista/',lang=de?'de-DE':'en-US',title=de?'Vista Terrassendielen':'Vista Decking';
      const source='<!doctype html><html lang="'+lang+'"><head><title>'+title+'</title><meta name="description" content="'+title+' CO-02"><link rel="canonical" href="'+url+'"><link rel="alternate" hreflang="'+lang+'" href="'+url+'">'+(de?'':'<link rel="alternate" hreflang="de-DE" href="https://example.org/de/vista/">')+'<script type="application/ld+json">'+JSON.stringify({'@context':'https://schema.org','@type':'Product',name:title,sku:'CO-02'})+'</script></head><body><h1>'+title+'</h1><img src="sample.jpg" alt="CO-02"></body></html>';
      pages.set(url,{source,result:analyze(url,source)});
    }
    edit(pages.keys().next().value);message('样例有意缺少德语回链、图片尺寸和部分标签，可编辑后复查。');
  };
  render();
})();
