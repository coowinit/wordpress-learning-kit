'use strict';
(() => {
  const $=s=>document.querySelector(s);
  const rows=[], ga=[], meta=[];
  const active=()=>rows[$('#leads').selectedIndex];
  window.WPLChannels={ga4:'G-DEMO',pixel:'12345'};
  window.gtag=(...a)=>ga.push(a);
  window.fbq=(...a)=>meta.push(a);
  window.dataLayer=[];
  const dump=obj=>JSON.stringify(obj,null,2);
  function logs(){
    $('#counts').textContent='dataLayer '+dataLayer.length+' · GA4 '+ga.length+' · Meta '+meta.length;
    $('#log').textContent=dump({GA4:ga,Meta:meta,dataLayer});
    $('#log').scrollTop=$('#log').scrollHeight;
  }
  function replay(){
    const r=active();
    if(r)document.dispatchEvent(new CustomEvent('wpl:saved',{detail:r.detail}));
    logs();
  }
  function show(){
    const r=active();
    for(const id of ['update','again','send','retry'])$('#'+id).disabled=!r;
    $('#sync').textContent='请先模拟保存。';
    if(!r)return;
    $('#owner').value=r.owner;$('#stage').value=r.stage;$('#due').value=r.due;
    $('#timeline').replaceChildren(...r.history.map(line=>{
      const li=document.createElement('li');li.textContent=line;return li;
    }));
    $('#send').disabled=r.status!=='排队中';
    $('#retry').disabled=!r.crm || r.status!=='失败';
    $('#sync').textContent=r.status+' · 尝试 '+r.attempt+' 次';
    const {event_id,product,intent,context}=r.detail;
    const tags=Object.fromEntries(Object.entries(context).filter(([key])=>key.includes('_utm_')));
    $('#payload').textContent=r.crm?dump({event:event_id,email:'demo@example.org',product,intent,
      stage:['new','contacted','qualified','quoted','won','lost'][$('#stage').selectedIndex],owner:r.owner,due:r.due,...tags}):'本条未授权 CRM。';
  }
  $('#reset').onclick=()=>location.reload();
  $('#leads').onchange=show;
  $('#fail').onclick=()=>$('#result').textContent='模拟保存失败 · 未创建询盘，也未发出转化。';
  $('#save').onclick=()=>{
    if(!$('#contact').checked){$('#result').textContent='需先确认联系授权。';return;}
    const context=window.wplContext(),product=Number($('#product').value);
    if(context.analytics)for(const touch of ['first','last']){
      const src=$('#'+touch).value;
      context[touch+'_utm_source']=src;
      context[touch+'_utm_medium']=src==='google'?'cpc':'paid_social';
      context[touch+'_utm_campaign']=product===102?'decking':'cladding';
    }
    const crm=$('#crm').checked;
    const detail={event_id:'00000000-0000-4000-8000-'+String(rows.length+1).padStart(12,'0'),product,intent:$('#intent').value,context};
    const source=context.analytics?context.first_utm_source+' → '+context.last_utm_source:'无来源记录';
    rows.push({detail,crm,stage:'待联系',owner:'未分配',due:'',history:['创建 · '+source],attempt:0,status:crm?'排队中':'未授权'});
    if(rows.length===1)$('#leads').replaceChildren();
    $('#leads').add(new Option('#'+rows.length+' · '+product+' · '+detail.intent+' · '+source));
    $('#leads').selectedIndex=rows.length-1;
    $('#result').textContent='已保存模拟询盘 #'+rows.length;
    show();replay();
  };
  $('#again').onclick=replay;
  $('#click').onclick=()=>{window.wplPush({event:'contact_click',channel:'whatsapp'});logs();};
  $('#update').onclick=()=>{
    const r=active();
    for(const k of ['stage','owner','due'])r[k]=$('#'+k).value;
    r.history.push([r.stage,r.owner,r.due,$('#note').value].filter(Boolean).join(' · '));
    if(r.crm){r.attempt=0;r.status='排队中';}
    show();
  };
  $('#send').onclick=()=>{
    const r=active(), code=parseInt($('#response').value,10);
    r.attempt++;
    r.status=code===200?'已受理':code===400||r.attempt>=3?'失败':'排队中';
    r.history.push('CRM · '+code+' · '+r.status);show();
  };
  $('#retry').onclick=()=>{active().attempt=0;active().status='排队中';show();};
  show();logs();
})();
