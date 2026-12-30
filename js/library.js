'use strict';
(() => {
  const $ = s => document.querySelector(s);
  const all = s => [...document.querySelectorAll(s)];
  const items = window.WPCatalog;
  const views=window.WPViews;
  const file=location.pathname.split('/').pop();
  // Use one local document so file-scoped storage follows chapter navigation.
  if (location.protocol==='file:' && file!=='index.html' && views[file]) {
    const target=new URL('index.html',location.href);
    target.search=location.search;
    target.hash=location.hash.startsWith('#case-')?location.hash:'#page-'+file.slice(0,2)+(location.hash?'-'+location.hash.slice(1):'');
    location.replace(target.href);
    return;
  }
  let current=file||'index.html',home=!$('#cases');
  const issues=window.WPIssues;
  for(const place of new Set(items.map(x=>x.place))) $('#place').add(new Option(place,place));
  for(const v of ['WP 已抽测','浏览器模拟','语法通过','资料核对','个人：通过','个人：失败','个人：待复测','个人：未记录']) $('#proof').add(new Option(v,v));
  issues.forEach(([name],i)=>$('#issue').add(new Option(name,String(i))));
  const args = new URLSearchParams(location.search);
  const inputs = ['q','cat','lang','risk','place','proof','issue'].map(k => $('#'+k));
  const search = $('#q');
  let quick = args.get('view') === 'quick';
  const results = $('#results');
  const display = $('#reading');
  const normalize = s => s.normalize('NFKC').toLowerCase();
  const index = items.map(x => ({
    item:x, name:normalize(x.id+' '+x.title),
    tags:normalize(x.tags+' '+x.chapter),
    text:normalize(Object.entries(x).filter(([k])=>k!=='revision').map(([,v])=>v).join(' '))
  }));
  const make = (type,text,cls) => {
    const el = document.createElement(type);
    el.textContent = text;
    if (cls) el.className = cls;
    return el;
  };
  function route(href) {
    const url=new URL(href,location.href);
    const name=url.pathname.split('/').pop();
    if(!views[name])return url.href;
    const hash=url.hash.startsWith('#case-')?url.hash:name==='index.html'?(url.hash||'#home'):'#page-'+name.slice(0,2)+(url.hash?'-'+url.hash.slice(1):'');
    return location.href.split('#')[0]+hash;
  }
  function bindLinks(){
    for(const a of all('a[href]')){
      const raw=a.getAttribute('href');
      if(/^[\w-]+\.html/.test(raw))a.href=route(raw);
      else if(!home && ['#directory','#cases','#top'].includes(raw))a.href='#page-'+current.slice(0,2)+'-'+raw.slice(1);
      else if(home && a.classList.contains('up'))a.href='#home';
    }
  }
  const personal=window.personalLibrary({make,feedback,go,filter:(cat,proof)=>{
    reset();$('#cat').value=cat;$('#proof').value=proof;render();$('#results').scrollIntoView();
  }});
  function mountView(dest){
    if(dest!==current){
      current=dest;home=dest==='index.html';
      const [title,nav,body]=views[dest];
      document.title=title;
      $('.chapter').outerHTML=nav;
      display.innerHTML=body;
      initCards();bindLinks();
    }
  }
  function go(x){
    mountView(x.page);
    reset();
    const hash='#case-'+x.id;
    if(location.hash===hash)reveal();else location.hash=hash;
  }
  function render() {
    const [q,cat,lang,risk,place,proof,issue] = inputs.map(el=>el.value.trim());
    const problem=issues[issue];
    $('#diagnosis').hidden=!problem;
    if(problem)$('#diagnosis').textContent=problem[2];
    const words = normalize(q).split(/\s+/).filter(Boolean);
    const active = inputs.some(el=>el.value.trim());
    const show = active || (home && quick);
    results.hidden = !show;
    display.hidden = show;
    $('.chapter').hidden = active;
    $('.hot').hidden = show || !home;
    const hits = $('.hits');
    hits.replaceChildren();
    if (!show) return;
    const matches = index.filter(({item:x,text}) =>
      (!cat || x.id.startsWith(cat+'-')) && (!lang || x.lang===lang) &&
      (!risk || x.risk===risk) && (!place || x.place===place) &&
      (!proof || (proof.startsWith('个人：')?'个人：'+personal.localState(x):x.status)===proof) &&
      (!problem || problem[3].split(' ').includes(x.id)) && words.every(w=>text.includes(w)));
    const score = row => words.reduce((n,w)=>n+(row.name.includes(w)?8:row.tags.includes(w)?4:0),0);
    if(problem)matches.sort((a,b)=>problem[3].indexOf(a.item.id)-problem[3].indexOf(b.item.id));
    else if (words.length) matches.sort((a,b)=>score(b)-score(a));
    $('.count').textContent = matches.length ? '共 '+matches.length+' 个案例 · 点击查看详情' : '没有匹配案例，请更换关键词或重置筛选。';
    for (const {item:x} of matches) {
      const a = make('a','','hit');
      a.href = route(x.page+'#case-'+x.id);
      a.append(make('b',x.id),make('strong',x.title),make('small',x.chapter+' · '+x.lang+' · '+x.where+' · '+x.status+(proof.startsWith('个人：')?' · '+proof:'')),
               make('span',x.risk,'risk r'+x.risk[0]));
      a.addEventListener('click',e=>{
        if (e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) return;
        e.preventDefault();go(x);
      });
      hits.append(a);
    }
  }
  function reset() {
    inputs.forEach(el=>el.value='');
    render();
  }
  function mode(value) {
    quick = value;
    document.body.classList.toggle('quick',quick);
    $('#quick').setAttribute('aria-pressed',String(quick));
    $('#learn').setAttribute('aria-pressed',String(!quick));
    bindLinks();
    render();
  }
  $('#learn').onclick=()=>mode(false);
  $('#quick').onclick=()=>mode(true);
  $('#reset').onclick=()=>{reset();search.focus();};
  inputs.forEach(el=>el.addEventListener('input',render));
  all('.hot button').forEach(b=>b.onclick=()=>{search.value=b.textContent;render();});
  document.addEventListener('keydown',e=>{
    if ($('dialog[open]') || e.isComposing || e.ctrlKey || e.metaKey || e.altKey) return;
    if (e.key==='/' && !e.target.matches('input,select,textarea')) {
      e.preventDefault();search.focus();search.select();
    }
    if (e.key==='Escape' && !results.hidden) reset();
    if (e.key==='Enter' && e.target===search && $('.hit')) $('.hit').click();
  });
  let timer;
  function feedback(text) {
    const toast=$('#toast');
    toast.textContent=text;toast.hidden=false;
    clearTimeout(timer); timer=setTimeout(()=>toast.hidden=true,2100);
  }
  async function copy(text,msg,id) {
    try {
      await navigator.clipboard.writeText(text);
    } catch {
      const field=$('#manual textarea');
      field.value=text;
      $('#manual').showModal(); field.focus();field.select();
      let ok=false;
      try { ok=document.execCommand('copy'); } catch {}
      if (!ok) return;
      $('#manual').close();
    }
    if(id)personal.track(id,"copy");
    feedback(msg);
  }
  const langs={PHP:'php',JavaScript:'javascript',Shell:'bash',JSON:'json'};
  function initCards(){
  all('article.code-card').forEach(card=>{
    const x=items.find(it=>'case-'+it.id===card.id);
    personal.mount(card,x);
    const pre=card.querySelector('pre');
    const code=card.querySelector('code');
    if (code) {
      const lang=langs[x.lang];
      if (window.Prism && Prism.languages[lang]) {
        code.innerHTML=Prism.highlight(x.code,Prism.languages[lang],lang);
      }
      const gutter=make('span',x.code.split('\n').map((_,i)=>i+1).join('\n'),'gutter');
      gutter.setAttribute('aria-hidden','true');
      pre.prepend(gutter);
    }
    card.querySelector('.bar').onclick=e=>{
      const b=e.target.closest('button');
      if (!b) return;
      const op=b.dataset.op;
      if (op==='source') {
        $('#source strong').textContent=x.source;
        $('#source textarea').value=x.code;
        $('#source').showModal();
        return;
      }
      if (op==='copy') return copy(x.code,'已复制 '+x.id+' · '+x.lang,x.id);
      if (op==='link') return copy(route(x.page+'#case-'+x.id),'已复制案例链接');
      if (op==='fold') {
        const folded=pre.classList.toggle('folded');
        b.textContent=folded?'展开全文':'收起';
        b.setAttribute('aria-expanded',String(!folded));
        pre.scrollTop=0;
      } else {
        const other=op==='wrap'?'lines':'wrap';
        pre.classList.remove(other);
        card.querySelector('[data-op="'+other+'"]').setAttribute('aria-pressed','false');
        b.setAttribute('aria-pressed',String(pre.classList.toggle(op)));
      }
    };
  });
  personal.refresh();
  all('.chapter details').forEach(menu=>menu.addEventListener('click',e=>{
    if(e.target.closest('a'))menu.open=false;
  }));
  }
  function reveal(){
    const hash=location.hash.slice(1);
    const id=hash.startsWith('case-')?hash.slice(5):'';
    const row=items.find(x=>x.id===id);
    const page=hash.match(/^page-([B0-9]\d)(?:-(.*))?$/);
    const dest=row?.page || (page?items.find(x=>x.id.startsWith(page[1]+'-'))?.page:
      (['','home','business','lessons','top'].includes(hash)?'index.html':current));
    if(!views[dest])return;
    mountView(dest);
    all('.code-card.focused').forEach(el=>el.classList.remove('focused'));
    if(row)document.getElementById('case-'+row.id).classList.add('focused');
    if(home && ['business','lessons','home'].includes(hash))mode(false);
    reset();
    if(row)personal.track(row.id);
    const el=document.getElementById(page?page[2]||'top':hash);
    (el||$('#top')).scrollIntoView();
  }
  initCards();mode(quick);
  if(location.hash)reveal();
  window.addEventListener('hashchange',reveal);
  window.addEventListener('load',()=>{if(location.hash)reveal();});
  window.addEventListener('pageshow',e=>{if(e.persisted)render();});
  $('#desk').addEventListener('close',()=>{if($('#proof').value.startsWith('个人：'))render();});
  document.addEventListener('click',e=>{
    const a=e.target.closest('a');
    if(!a || !a.hash || e.defaultPrevented || e.ctrlKey || e.metaKey || e.shiftKey || e.altKey)return;
    if(a.hash.startsWith('#case-')){
      const item=items.find(x=>'#case-'+x.id===a.hash);
      if(item){e.preventDefault();go(item);}
    }else if(a.href===location.href){e.preventDefault();reveal();}
  });
  const up=$('.up');
  function scrollState(){up.hidden=window.scrollY<450;}
  let readingTimer;
  window.addEventListener('scroll',()=>{
    scrollState();
    clearTimeout(readingTimer);
    readingTimer=setTimeout(()=>{
      if(home || display.hidden || document.hidden || $('dialog[open]'))return;
      const card=document.elementFromPoint(innerWidth/2,innerHeight*0.4)?.closest('article.code-card');
      if(card)personal.track(card.id.slice(5));
    },1800);
  },{passive:true});
  scrollState();
})();
