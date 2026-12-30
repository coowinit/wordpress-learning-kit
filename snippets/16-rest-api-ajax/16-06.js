(async () => {
  const link = document.querySelector('link[rel="https://api.w.org/"]');
  if (!link) throw new Error('未找到 REST 根地址');
  const url = new URL(link.href);
  if (url.searchParams.has('rest_route')) {
    url.searchParams.set('rest_route', '/mysite/v1/products');
  } else {
    url.pathname = url.pathname.replace(/\/?$/, '/mysite/v1/products');
  }
  const response = await fetch(url);
  if (!response.ok) throw new Error('HTTP ' + response.status);
  console.log((await response.json()).items);
})().catch(console.error);
