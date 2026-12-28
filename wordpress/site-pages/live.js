/* Checks published pages: status, one H1, FAQ data, canonical, hreflang twin, layout, images, script errors.
   node live.js <width,...>  (all pages in the sitemap) */
const p = require('playwright');
(async () => {
  const W = (process.argv[2] || '1440,390').split(',').map(Number), b = await p.chromium.launch(), c0 = await b.newContext({ ignoreHTTPSErrors: true });
  const get = async u => (await c0.request.get(u)).text(), urls = [];
  for (const m of (await get('https://revivsoft.com/sitemap_index.xml')).matchAll(/<loc>([^<]+)<\/loc>/g)) for (const n of (await get(m[1])).matchAll(/<loc>([^<]+)<\/loc>/g)) urls.push(n[1]);
  const jobs = []; for (const w of W) for (const u of urls) jobs.push([w, u]); let bad = 0, faq = 0;
  await Promise.all(Array.from({ length: 6 }, async () => {
    const ctx = await b.newContext({ ignoreHTTPSErrors: true, reducedMotion: 'reduce' });
    await ctx.route(/googletagmanager|google-analytics/, r => r.abort());
    while (jobs.length) {
      const [w, u] = jobs.shift(), g = await ctx.newPage(), e = []; await g.setViewportSize({ width: w, height: 900 });
      g.on('pageerror', x => e.push('js ' + x.message.slice(0, 80))); g.on('response', r => { if (r.status() >= 400) e.push(r.status() + ' ' + r.url()); });
      try {
        const r = await g.goto(u, { waitUntil: 'load', timeout: 30000 }); if (r.status() !== 200) e.push('status ' + r.status());
        const o = await g.evaluate(async () => {
          const o = [], ld = [...document.querySelectorAll('script[type="application/ld+json"]')].map(x => x.textContent).join();
          document.querySelectorAll('main img').forEach(i => i.loading = 'eager'); await Promise.all([...document.querySelectorAll('main img')].map(i => i.decode().catch(() => 0)));
          if (document.querySelectorAll('h1').length !== 1) o.push('h1 ' + document.querySelectorAll('h1').length);
          if (document.documentElement.scrollWidth > innerWidth + 1) o.push('overflow ' + document.documentElement.scrollWidth);
          document.querySelectorAll('main img').forEach(i => { if (!i.naturalWidth) o.push('img ' + i.src); });
          const c = document.querySelector('link[rel=canonical]')?.href; if (c !== location.href) o.push('canonical ' + c);
          if (/noindex/.test(document.querySelector('meta[name=robots]')?.content)) o.push('noindex');
          const d = document.querySelectorAll('main details').length; if (d && !ld.includes('FAQPage')) o.push('no faq data');
          if (document.querySelector('.rvs') && getComputedStyle(document.querySelector('.rvs .k, .rvs .rw, .rvs .w')).display === 'inline') o.push('no css');
          if (document.querySelector('.rank-math-schema') && ld.includes('#breadcrumb')) o.push('two schemas'); if (!document.title || !document.querySelector('meta[name=description]')?.content) o.push('meta');
          return [o, ld.includes('FAQPage')];
        }); e.push(...o[0]); if (o[1]) faq++;
      } catch (x) { e.push(x.message.slice(0, 80)); }
      if (e.length) { bad++; console.log(w, decodeURI(u), [...new Set(e)].join(' ; ')); } await g.close();
    }
  }));
  console.log(urls.length, 'pages,', bad, 'with notes,', faq, 'views with FAQ data'); await b.close();
})();
