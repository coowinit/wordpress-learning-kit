(() => {
  const seen = new Set();
  document.addEventListener('wpl:saved', e => {
    const {event_id, product, intent} = e.detail || {};
    if (typeof event_id !== 'string' || !/^[a-f0-9]{8}-(?:[a-f0-9]{4}-){3}[a-f0-9]{12}$/i.test(event_id)) return;
    if (!Number.isSafeInteger(product) || product < 1 || !['dealer','sample','quote'].includes(intent)) return;
    const context = e.detail.context || window.wplContext();
    if (!context.analytics && !context.ads) return;
    if (seen.has(event_id)) return;
    seen.add(event_id);
    window.wplPush({event:'generate_lead', event_id, product_id:product, lead_type:intent},context);
  });
})();
