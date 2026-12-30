(() => {
  // Opt-in adapters for site-managed tags. No SDK is downloaded here.
  window.wplDispatch = (payload,codes,measurement,advertising) => {
    const {ga4,pixel} = window.WPLChannels || {};
    const lead = payload.event === 'generate_lead';
    if (!lead && payload.event !== 'contact_click') return;
    const fields = lead ? {event_id:payload.event_id,product_id:payload.product_id,lead_type:payload.lead_type}
                        : {channel:payload.channel};
    if (measurement && /^G-[A-Z0-9]+$/.test(ga4) && typeof window.gtag === 'function') {
      try {
        window.gtag('event',payload.event,{...fields,...codes,send_to:ga4});
      } catch { document.dispatchEvent(new CustomEvent('wpl:tag-error',{detail:'ga4'})); }
    }
    if (advertising && /^[0-9]+$/.test(pixel) && typeof window.fbq === 'function') {
      try {
        if (lead) {
          window.fbq('trackSingle',String(pixel),'Lead',
            {content_ids:[String(payload.product_id)],content_category:payload.lead_type},
            {eventID:payload.event_id});
        } else {
          window.fbq('trackSingle',String(pixel),'Contact',{contact_channel:payload.channel});
        }
      } catch { document.dispatchEvent(new CustomEvent('wpl:tag-error',{detail:'meta'})); }
    }
  };
})();
