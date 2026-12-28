/* Shows built pages inside the live header and footer before publishing.
   node preview.js <width,width> <scale> <out dir> [file ...]   files are names in dist/ without .html */
const p = require('playwright'), fs = require('fs'), path = require('path');
(async () => {
  const widths = (process.argv[2] || '1440').split(',').map(Number), scale = +(process.argv[3] || 1), out = process.argv[4], only = process.argv.slice(5);
  const D = path.join(__dirname, 'dist') + '/', PP = path.join(__dirname, '../product-pages/');
  fs.mkdirSync(out, { recursive: true });
  const pages = JSON.parse(fs.readFileSync(D + 'manifest.json')).pages.filter(x => !only.length || only.includes(x.name) || only.includes(x.lang + ':' + x.name));
  const css = fs.readFileSync(PP + 'product.css', 'utf8') + fs.readFileSync(path.join(__dirname, 'site.css'), 'utf8') + '[class*=consent],[id*=consent],.wa-float{display:none!important}';
  const js = fs.readFileSync(PP + 'product.js', 'utf8') + ';' + fs.readFileSync(path.join(__dirname, 'site.js'), 'utf8');
  const b = await p.chromium.launch(), cache = {}, jobs = [];
  for (const w of widths) for (const g of pages) jobs.push([w, g]);
  await Promise.all([0, 1, 2, 3].map(async () => {
    const ctx = await b.newContext({ deviceScaleFactor: scale, ignoreHTTPSErrors: true, reducedMotion: 'reduce' });
    await ctx.route('**/*', async r => {
      const u = r.request().url();
      if (/assets\/pages\//.test(u)) return r.fulfill({ path: D + 'assets/' + u.split('/').pop().split('?')[0] });
      if (/googletagmanager|analytics|clarity|facebook/.test(u)) return r.abort();
      if (cache[u]) return r.fulfill(cache[u]);
      try { const x = await r.fetch(); cache[u] = { status: x.status(), headers: x.headers(), body: await x.body() }; await r.fulfill(cache[u]); } catch (e) { await r.abort().catch(() => {}); }
    });
    while (jobs.length) {
      const [w, g] = jobs.shift(), page = await ctx.newPage(); await page.setViewportSize({ width: w, height: 900 });
      const err = []; page.on('pageerror', e => err.push(e.message.slice(0, 90)));
      await page.goto('https://revivsoft.com' + (g.lang === 'en' ? '/en' : '') + '/sakn-desk/', { waitUntil: 'load' });
      await page.evaluate(([h, c]) => { document.querySelector('main').innerHTML = h; const s = document.createElement('style'); s.textContent = c; document.head.append(s); document.querySelectorAll('main img').forEach(i => i.loading = 'eager'); }, [fs.readFileSync(D + g.file, 'utf8'), css]);
      await page.evaluate(js); await page.evaluate(() => [...document.querySelectorAll('body *')].forEach(e => { if (getComputedStyle(e).position === 'fixed' && !e.closest('header')) e.style.setProperty('display', 'none', 'important'); }));
      await page.evaluate(() => Promise.all([...document.querySelectorAll('main img')].map(i => i.decode().catch(() => 0))));
      const r = await page.evaluate(() => {
        const o = [], W = document.documentElement.clientWidth;
        if (document.documentElement.scrollWidth > W + 1) o.push('overflow ' + document.documentElement.scrollWidth);
        document.querySelectorAll('main img').forEach(i => { if (!i.naturalWidth) o.push('img ' + i.src); });
        document.querySelectorAll('main h1,main h2,main h3,main p,main b,main a,main li,main button,main label span').forEach(e => {
          const s = getComputedStyle(e); if (!e.textContent.trim() || !e.offsetWidth || e.closest('[aria-hidden=true],.sw,.scr')) return;
          const q = e.getBoundingClientRect(); if ((q.right > W + 1 || q.left < -1) && !e.closest('.chs,[role=tablist]')) o.push('out ' + e.tagName + ' ' + e.textContent.trim().slice(0, 30));
          if (e.scrollWidth > e.clientWidth + 2 && s.display !== 'inline') o.push('wide ' + e.tagName + ' ' + e.textContent.trim().slice(0, 30));
        });
        document.querySelectorAll('main .k,main .rw .l,main .sh').forEach(k => { const a = k.getBoundingClientRect(); [...k.children].forEach(c => { if (c.matches('.abs,.mp,svg')) return; const q = c.getBoundingClientRect(); if (q.bottom > a.bottom + 2) o.push('cut ' + c.textContent.trim().slice(0, 30)); }); });
        return [document.querySelector('main').offsetHeight, ...new Set(o)].slice(0, 9);
      });
      await page.screenshot({ path: `${out}/${g.lang}-${g.name}-${w}.jpg`, type: 'jpeg', quality: 80, clip: await page.evaluate(() => { const m = document.querySelector('main').getBoundingClientRect(); return { x: 0, y: m.top + scrollY, width: document.documentElement.clientWidth, height: m.height }; }), fullPage: true });
      if (r.length > 1 || err.length) console.log(w, g.lang, g.name, JSON.stringify(r), err.join(' / ')); await page.close();
    }
  }));
  console.log('done'); await b.close();
})();
