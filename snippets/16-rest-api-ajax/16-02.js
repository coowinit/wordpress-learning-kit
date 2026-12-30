fetch(mysiteAjax.ajaxUrl, {
  method: 'POST',
  headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
  body: new URLSearchParams({
    action: 'mysite_get_message',
    nonce: mysiteAjax.nonce
  })
})
.then(response => response.json())
.then(data => console.log(data));
