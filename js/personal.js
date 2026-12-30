'use strict';
window.personalLibrary = function({make,feedback,go,filter}) {
  const $=s=>document.querySelector(s);
  const items=window.WPCatalog, byId=new Map(items.map(x=>[x.id,x]));
  const key='wpl.personal.1', dialog=$('#desk'), area=$('#deskBody');
  const empty=()=>({favorites:[],notes:{},tests:{},view:[],copy:[]});
  let data=empty(), memory=false, dirty=false, currentTab='收藏';
  const btn=(label,fn,cls='')=>{
    const node=make('button',label,cls); node.onclick=fn; return node;
  };
  const say=s=>$('#notice').textContent=s;
  const check=ok=>{if (!ok) throw Error('格式错误、内容超限或包含未知案例');};
  function validate(d) {
    const known=id=>byId.has(id);
    const object=o=>o && typeof o==='object' && !Array.isArray(o);
    const str=(v,n)=>typeof v==='string' && v.length<=n;
    check(object(d) && Array.isArray(d.favorites) && d.favorites.every(known) &&
      new Set(d.favorites).size===d.favorites.length && object(d.notes) && object(d.tests));
    for(const [id,n] of Object.entries(d.notes)) check(known(id) && str(n,4000) && n.trim());
    for(const [id,t] of Object.entries(d.tests)) {
      check(known(id) && object(t) && Object.keys(t).length===5 && ['通过','失败','待复测'].includes(t.state) &&
        str(t.env,120) && t.env.trim() && str(t.detail,500) && str(t.date,30) &&
        Number.isFinite(Date.parse(t.date)) && str(t.rev,64) && /^[a-f0-9]{64}$/.test(t.rev));
    }
    for(const k of ['view','copy']) check(Array.isArray(d[k]) && d[k].length<=50 &&
      d[k].every(v=>object(v) && known(v.id) && Number.isSafeInteger(v.at) && v.at>0 && v.at<8640000000000000));
    return d;
  }
  function temporary() {
    memory=true;
    $('#storageHint').hidden=false;
    $('#storageHint').textContent='本地存储不可用或数据异常。当前修改只在本页有效，刷新或关闭前请到「我的资料」导出。';
  }
  function load(){
    try {
      data=validate(JSON.parse(localStorage.getItem(key)||'null')||empty());
      localStorage.setItem(key+'.probe','1');localStorage.removeItem(key+'.probe');
    } catch {temporary();}
  }
  load();
  function save(){
    if (!memory) try {localStorage.setItem(key,JSON.stringify(data));} catch {temporary();}
    refresh();
  }
  const localState=x=>!data.tests[x.id]?'未记录':data.tests[x.id].rev===x.revision?data.tests[x.id].state:'待复测';
  function refresh(){
    for(const el of document.querySelectorAll('.personal')){
      const x=byId.get(el.dataset.id), star=data.favorites.includes(x.id);
      const buttons=el.querySelectorAll('button');
      buttons[0].textContent=star?'★ 已收藏':'☆ 收藏';
      buttons[0].setAttribute('aria-pressed',star);
      buttons[1].textContent=data.notes[x.id]?'编辑笔记':'写笔记';
      buttons[2].textContent='实测 · '+localState(x);
      el.querySelector('small').textContent=x.env;
    }
    $('#mine').textContent='☆ 我的资料 · '+data.favorites.length;
  }
  function track(id,k='view'){
    if(!byId.has(id))return;
    if(k==='view' && data.view[0]?.id===id && Date.now()-data.view[0].at<3000)return;
    data[k]=[{id,at:Date.now()},...data[k].filter(v=>v.id!==id)].slice(0,50);
    save();
  }
  function toggle(id){
    const on=data.favorites.includes(id);
    data.favorites=on?data.favorites.filter(v=>v!==id):[id,...data.favorites];
    save(); feedback((on?'已移除收藏 ':'已收藏 ')+id+(memory?' · 仅本页':''));
  }
  function mount(card,x){
    const row=make('div','','personal');row.dataset.id=x.id;
    row.append(btn('',()=>toggle(x.id)),btn('',()=>editor(x)),btn('',()=>testing(x)),make('small',''));
    card.querySelector('.manual').before(row);
    card.addEventListener('click',()=>track(x.id),true);
  }
  const discard=()=>!dirty || confirm('放弃尚未保存的修改？');
  function close(){dirty=false;dialog.close();}
  $('#dismiss').onclick=()=>{if(discard())close();};
  dialog.oncancel=e=>{if(!discard())e.preventDefault();else dirty=false;};
  function open(title){
    dirty=false;say('');area.replaceChildren();$('#deskTitle').textContent=title;
    if(!dialog.open)dialog.showModal();
    dialog.scrollTop=0;
  }
  function input(label,value,max,tag='textarea'){
    const l=make('label',label), el=make(tag,'');
    l.append(el);area.append(l);el.maxLength=max;el.value=value;
    el.oninput=()=>dirty=true;
    return el;
  }
  function finish(msg){save();close();feedback(msg+(memory?' · 仅本页':''));}
  function editor(x){
    open(x.id+' · 个人笔记');
    area.append(make('strong',x.title));
    const n=input('仅保存在本机，最多 4000 字。请勿填写客户信息或密钥。',data.notes[x.id]||'',4000);
    area.append(btn('保存笔记',()=>{
      if(!n.value.trim()) return say('请填写内容或使用删除按钮。');
      data.notes[x.id]=n.value;finish('笔记已保存');
    }));
    if(data.notes[x.id])area.append(btn('删除笔记',()=>{
      if(confirm('删除此案例的笔记？')){delete data.notes[x.id];finish('已删除笔记');}
    },'plain'));
    n.focus();
  }
  function testing(x){
    open(x.id+' · 兼容性记录');
    const t=data.tests[x.id];
    area.append(make('strong',x.title),make('p',x.status+' · '+x.env,'evidence'),make('p',x.record),
      make('p','安装位置 · '+x.where),make('p','记录最近一次本地测试。项目抽测结果保持独立。'));
    if(t)area.append(make('small','上次记录 '+new Date(t.date).toLocaleString()+(t.rev===x.revision?'':' · 代码或依赖已变更，请复测')));
    const env=input('站点环境与版本（如 WP 6.8.3 / PHP 8.3）',t?.env||'',120,'input');
    const state=make('select','');state.setAttribute('aria-label','实测结果');
    for(const v of ['待复测','通过','失败'])state.add(new Option(v,v));
    state.value=t?localState(x):'待复测';state.onchange=()=>dirty=true;area.append(state);
    const detail=input('测试结果或复现步骤（选填）',t?.detail||'',500);
    area.append(btn('保存实测',()=>{
      if(!env.value.trim())return say('请注明测试环境与版本。');
      data.tests[x.id]={env:env.value.trim(),state:state.value,detail:detail.value,date:new Date().toISOString(),rev:x.revision};
      finish('实测记录已保存');
    }));
    if(t)area.append(btn('删除记录',()=>{if(confirm('删除本条实测记录？')){delete data.tests[x.id];finish('记录已删除');}},'plain'));
  }
  function exportData(){
    const {favorites,notes,tests}=data;
    const payload={format:'wpl-personal',version:1,favorites,notes,tests};
    const link=make('a','');link.download='WPL-backup-'+new Date().toISOString().slice(0,10)+'.json';
    link.href=URL.createObjectURL(new Blob([JSON.stringify(payload,null,2)],{type:'application/json'}));
    document.body.append(link);link.click();link.remove();setTimeout(()=>URL.revokeObjectURL(link.href),30000);
    say('已请求下载，请核对浏览器下载记录。');
  }
  async function importData(file){
    if(!file)return;
    try{
      check(file.size<=6000000);
      const v=JSON.parse(await file.text());
      check(v?.format==='wpl-personal' && v.version===1);
      const {favorites,notes,tests}=validate({...v,view:[],copy:[]});
      if(!dialog.open || currentTab!=='备份')return;
      const preview=$('#preview');preview.replaceChildren();
      const clashes=[notes,tests].reduce((n,obj,i)=>n+Object.keys(obj).filter(id=>id in (i?data.tests:data.notes)).length,0);
      preview.append(make('p','导入预览 · 收藏 '+favorites.length+'，笔记 '+Object.keys(notes).length+'，实测 '+Object.keys(tests).length+'。同编号记录 '+clashes+' 条。'));
      function apply(mode){
        if(mode!=='keep' && !confirm(mode==='replace'?'替换全部收藏、笔记和实测记录？建议先导出备份。':'覆盖同编号笔记和实测记录？'))return;
        const merge=(a,b)=>mode==='replace'?b:mode==='keep'?{...b,...a}:{...a,...b};
        data.favorites=mode==='replace'?favorites:[...new Set([...data.favorites,...favorites])];
        data.notes=merge(data.notes,notes);data.tests=merge(data.tests,tests);
        save();mine('备份');say(memory?'已导入当前页面，请及时导出。':'已导入并保存在本机。');
      }
      preview.append(btn('合并并保留本机冲突项',()=>apply('keep')),btn('合并并采用导入项',()=>apply('overwrite'),'plain'),btn('全部替换',()=>apply('replace'),'plain'));
    }catch{say('无法导入。请检查文件格式、版本、大小及案例编号。原数据未修改。');}
  }
  function jump(x){
    return btn(x.id+'  '+x.title,()=>{close();go(x);},'jump');
  }
  function mine(tab='收藏'){
    currentTab=tab;open('我的资料');
    const nav=make('div','','tabs');
    for(const v of ['收藏','笔记','最近浏览','复制历史','备份'])nav.append(btn(v,()=>mine(v),v===tab?'selected':'plain'));
    area.append(nav);
    if(tab==='备份'){
      area.append(make('p','收藏 '+data.favorites.length+' · 笔记 '+Object.keys(data.notes).length+' · 实测 '+Object.keys(data.tests).length),
        make('p','JSON 备份包含收藏、笔记和个人实测，不含历史。文件为明文，请妥善保管。移动目录、更换浏览器或清理缓存前请先导出。'),
        btn('导出 JSON',exportData));
      const file=make('input','');file.type='file';file.accept='.json,application/json';
      const preview=make('div','');preview.id='preview';
      file.onchange=()=>{say('');preview.replaceChildren();importData(file.files[0]);};
      const label=make('label','导入备份（最多 6 MB）');label.append(file);area.append(label,preview);return;
    }
    const k=tab==='最近浏览'?'view':tab==='复制历史'?'copy':null;
    const ids=k?data[k].map(v=>v.id):tab==='收藏'?data.favorites:Object.keys(data.notes);
    if(k)area.append(make('p',k==='copy'?'仅记录复制成功的代码，每个编号保留最近一次。':'记录定位、操作或滚动后停留阅读的案例，最多 50 个编号。'));
    if(!ids.length){area.append(make('p','暂无记录。可在案例卡片中操作。','evidence'));return;}
    if(k)area.append(btn('清空'+tab,()=>{if(confirm('确认清空'+tab+'？')){data[k]=[];save();mine(tab);}},'plain'));
    const search=make('input','');search.placeholder='筛选编号、标题或笔记';search.type='search';search.setAttribute('aria-label',search.placeholder);
    const list=make('div','');area.append(search,list);
    search.oninput=()=>{
      list.replaceChildren();
      ids.forEach((id,i)=>{
        const x=byId.get(id),note=data.notes[id]||'';
        if(!(id+x.title+note).toLowerCase().includes(search.value.toLowerCase().trim()))return;
        const r=make('div','','entry');r.append(jump(x));
        if(k)r.append(make('small',new Date(data[k][i].at).toLocaleString()),btn('移除',()=>{data[k]=data[k].filter(v=>v.id!==id);save();mine(tab);},'plain'));
        else{
          if(note)r.append(make('p',note,'noteText'));
          r.append(btn(note?'编辑笔记':'写笔记',()=>editor(x),'plain'));
          if(tab==='收藏')r.append(btn('取消收藏',()=>{toggle(id);mine(tab);},'plain'));
        }
        list.append(r);
      });
      if(!list.childElementCount)list.append(make('p','没有匹配记录'));
    };search.oninput();
  }
  function coverage(){
    open('兼容性与测试覆盖率');
    area.append(make('p','项目抽测按案例编号统计，不代表完整代码行覆盖或其他版本兼容。仅限 WordPress 6.8.3 隔离站，邮件和外部服务未实接。','evidence'));
    const matrix=make('div','','matrix');
    for(const version of ['8.1.34','8.3.38','8.4.29']){
      const block=make('div','');block.append(make('b','PHP '+version),make('small','全库断言 120 / 120'));
      matrix.append(block);
    }
    area.append(matrix);
    const cat=make('select','');cat.setAttribute('aria-label','覆盖率范围');
    for(const el of $('#cat').options)cat.add(new Option(el.textContent,el.value));
    cat.value=$('#cat').value;
    const panel=make('div','');area.append(cat,panel);
    cat.onchange=()=>{
      panel.replaceChildren();
      const rows=items.filter(x=>!cat.value || x.id.startsWith(cat.value+'-'));
      const wp=rows.filter(x=>x.status==='WP 已抽测').length;
      const php=rows.filter(x=>x.lang==='PHP').length;
      panel.append(make('p','共 '+rows.length+' 个案例 · '+(php?'PHP 案例 WordPress 抽测率 '+wp+'/'+php+'（'+(wp*100/php).toFixed(1)+'%）':'无 PHP 案例')));
      for(const [title,values,get] of [['项目验证',['WP 已抽测','浏览器模拟','语法通过','资料核对'],x=>x.status],['我的实测',['通过','失败','待复测','未记录'],localState]]){
        panel.append(make('strong',title));
        for(const v of values){
          const n=rows.filter(x=>get(x)===v).length;
          const b=btn(v+' · '+n,()=>{close();filter(cat.value,title==='项目验证'?v:'个人：'+v);},'meter');
          b.style.setProperty('--part',100*n/rows.length+'%');b.disabled=!n;panel.append(b);
        }
      }
      for(const x of rows.filter(x=>data.tests[x.id])){
        const t=data.tests[x.id],r=make('div','','entry');
        r.append(jump(x),make('small',localState(x)+' · '+t.env),btn('编辑',()=>testing(x),'plain'));panel.append(r);
      }
    };cat.onchange();
  }
  $('#mine').onclick=()=>mine();$('#coverage').onclick=coverage;
  window.addEventListener('storage',e=>{if(!memory && (e.key===key || !e.key)){load();refresh();if(dialog.open)say('其他标签页的数据已更新，请重新打开查看。');}});
  return {track,refresh,mount,localState};
};
