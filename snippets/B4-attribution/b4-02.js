(() => {
  const analytics = document.querySelector('[data-wpl-consent]');
  const ads = document.querySelector('[data-wpl-ads]');
  const key = 'wpl.touch.v2';
  const allowed = {
    utm_source:['google','facebook','instagram','linkedin'],
    utm_medium:['cpc','paid_social','organic'],
    utm_campaign:['decking','fencing','cladding','dealer']
  };
  function clean(row) {
    const tags = {};
    for (const [k,options] of Object.entries(allowed)) {
      const v = row?.[k];
      if (typeof v === 'string' && options.includes(v.toLowerCase())) tags[k] = v.toLowerCase();
    }
    return tags;
  }
  let touch = {};
  function update() {
    if (!analytics?.checked) {
      touch = {};
      try { sessionStorage.removeItem(key); } catch {}
      return;
    }
    const current = clean(Object.fromEntries(new URLSearchParams(location.search)));
    if (Object.keys(current).length) {
      if (!touch.first) touch.first = current;
      touch.last = current;
    }
    try { sessionStorage.setItem(key, JSON.stringify(touch)); } catch {}
  }
  if (analytics) {
    try {
      const saved = JSON.parse(sessionStorage.getItem(key));
      if (saved && typeof saved === 'object') {
        for (const k of ['first','last']) {
          const row = clean(saved[k]);
          if (Object.keys(row).length) touch[k] = row;
        }
        analytics.checked = true;
      } else analytics.checked = false;
    } catch { analytics.checked = false; }
    analytics.addEventListener('change', update);
    update();
  }
  if (ads) ads.checked = false;
  window.wplContext = () => {
    const data = {};
    if (analytics?.checked) {
      data.analytics = 'yes';
      for (const k of ['first','last']) {
        for (const [name,value] of Object.entries(touch[k] || {})) data[k+'_'+name] = value;
      }
    }
    if (ads?.checked) data.ads = 'yes';
    return data;
  };
  window.wplPush = (payload, submitted = window.wplContext()) => {
    const now = window.wplContext();
    const measurement = now.analytics === 'yes' && submitted.analytics === 'yes';
    const advertising = now.ads === 'yes' && submitted.ads === 'yes';
    if (!measurement && !advertising) return;
    const codes = {};
    if (measurement) {
      for (const k of Object.keys(allowed)) {
        for (const p of ['first_','last_']) {
          const value = submitted[p+k];
          if (allowed[k].includes(value)) codes[p+k] = value;
        }
        if (codes['last_'+k]) codes[k] = codes['last_'+k];
      }
      window.dataLayer = window.dataLayer || [];
      window.dataLayer.push({...codes, ...payload, wpl_ads_allowed:advertising});
    }
    window.wplDispatch?.(payload,codes,measurement,advertising);
  };
})();
