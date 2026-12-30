document.addEventListener('click', e => {
  const link = e.target.closest('a[href]');
  if (!link) return;
  let channel;
  if (link.protocol === 'tel:') channel = 'phone';
  else if (link.protocol === 'mailto:') channel = 'email';
  else if (link.protocol === 'https:' && ['wa.me','api.whatsapp.com'].includes(link.hostname)) channel = 'whatsapp';
  if (channel) window.wplPush({event:'contact_click', channel});
});
