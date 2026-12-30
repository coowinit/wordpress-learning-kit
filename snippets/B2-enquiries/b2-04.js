document.addEventListener('submit', async event => {
  const form = event.target;
  if (!form.matches('.wpl-lead')) return;
  event.preventDefault();
  const button = form.querySelector('button');
  const status = form.querySelector('[role=status]');
  const text = JSON.parse(form.dataset.text || '[]');
  if (button.disabled) return;
  button.disabled = true;
  status.textContent = text[0] || 'Sending…';
  try {
    const body = new FormData(form);
    const context = window.wplContext?.() || {};
    for (const [key,value] of Object.entries(context)) body.set(key,value);
    const response = await fetch(form.action, {method:'POST', body});
    const result = await response.json();
    if (!response.ok || !result.success || !result.data.event_id) {
      status.textContent = text[response.status === 409 ? 4 : response.status === 503 ? 5 : 3] || (typeof result.data === 'string' ? result.data : 'Refresh and check the form.');
      return;
    }
    status.textContent = text[1] || 'Thank you. Your enquiry has been received.';
    form.reset();
    document.dispatchEvent(new CustomEvent('wpl:saved', {detail:{...result.data,context}}));
  } catch {
    status.textContent = text[2] || 'Unable to confirm receipt. Please check before retrying.';
  } finally {
    button.disabled = false;
  }
});
