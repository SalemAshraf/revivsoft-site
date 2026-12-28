/* Draws one share image (1200x630) per page into dist/<lang>-<path>.jpg.
   The headline, colours and picture come from the live page.
   node render.js [path ...]   e.g. node render.js shopify en/shopify ; no path = every page in the sitemap */
const { chromium } = require('playwright'), fs = require('fs'), path = require('path');
const S = 'https://revivsoft.com', A = S + '/wp-content/themes/reviv-theme/';
const TH = { o: ['#3a1020', '#c23d1d', '#ffb38a'], gx: ['#0b2f25', '#2c6a3c', '#b7e94b'], bl: ['#0c1f3f', '#23539f', '#6fd0ff'], te: ['#073f3b', '#0d8479', '#6ff0e0'], gn: ['#0a4a2a', '#128a4c', '#6df0a4'], pu: ['#24133f', '#6b3fb5', '#e0a6ff'] };
const DRAFTS = { 'ecommerce-website-cost': { h1: 'كم تكلفة تصميم <em>متجر إلكتروني؟</em>', img: A + 'assets/home/phone-shop.webp', th: 'o' }, 'shopify-vs-woocommerce': { h1: 'شوبيفاي أم <em>ووكومرس؟</em>', img: A + 'assets/home/phone-shop.webp', th: 'gx' }, 'en/ecommerce-website-cost': { h1: 'What does an online store <em>cost?</em>', img: A + 'assets/home/phone-shop.webp', th: 'o' }, 'en/shopify-vs-woocommerce': { h1: 'Shopify or <em>WooCommerce?</em>', img: A + 'assets/home/phone-shop.webp', th: 'gx' } };
const card = p => {
  const ar = p.lang === 'ar', [a, b, c] = TH[p.th] || TH.o, tall = /phone/.test(p.img), n = p.h1.replace(/<[^>]+>/g, '').length, fs_ = n > 62 ? 46 : n > 42 ? 54 : 64;
  return `<!doctype html><html lang="${p.lang}" dir="${ar ? 'rtl' : 'ltr'}"><head><base href="${S}/"><link rel="stylesheet" href="${A}fonts.css"><style>
*{margin:0;box-sizing:border-box}body{width:1200px;height:630px;overflow:hidden;background:#0d0a13;color:#fff;font-family:Alexandria,sans-serif;position:relative}
.p{position:absolute;inset-block:0;inset-inline-end:0;width:470px;overflow:hidden;background:radial-gradient(75% 70% at 50% 108%,${c},transparent 70%),linear-gradient(160deg,${a},${b})}
.v{position:absolute;overflow:hidden;background:#0b0b0d;box-shadow:0 40px 80px -20px #000}
.v img{display:block;width:100%;height:auto}
.tall{width:290px;top:70px;inset-inline-start:90px;border-radius:40px;padding:9px;transform:rotate(${ar ? -4 : 4}deg)}.tall img{border-radius:32px}
.wide{width:660px;top:150px;inset-inline-start:52px;border-radius:20px;border:7px solid rgba(255,255,255,.14)}
.t{position:absolute;inset-block:0;inset-inline-start:0;width:730px;padding:64px 40px 60px;padding-inline-start:72px;display:flex;flex-direction:column}
.l{display:flex;align-items:center;gap:16px;font-size:30px;font-weight:700}.l img{width:56px;height:56px}
h1{margin:auto 0;font-size:${fs_}px;line-height:1.42;font-weight:700;text-wrap:balance}h1 em{font-style:normal;color:#ff8a6d}
.u{font-size:25px;color:#b9b2c6;font-weight:500;direction:ltr;text-align:${ar ? 'right' : 'left'}}
.b{position:absolute;bottom:0;inset-inline:0;height:10px;background:#ff5a36}</style></head><body>
<div class="p"><div class="v ${tall ? 'tall' : 'wide'}"><img src="${p.img}"></div></div>
<div class="t"><div class="l"><img src="${A}assets/reviv-icon.svg"><span>${ar ? 'ريفيف سوليوشنز' : 'Reviv Solutions'}</span></div><h1>${p.h1}</h1><div class="u">revivsoft.com</div></div><div class="b"></div></body></html>`;
};
(async () => {
  const out = path.join(__dirname, 'dist'); fs.mkdirSync(out, { recursive: true });
  const b = await chromium.launch(), ctx = await b.newContext({ viewport: { width: 1200, height: 630 }, ignoreHTTPSErrors: true });
  let list = process.argv.slice(2);
  if (!list.length) list = [...(await (await ctx.request.get(S + '/page-sitemap.xml')).text()).matchAll(/<loc>([^<]+)/g)].map(m => m[1].replace(S + '/', '').replace(/\/$/, '')).filter(x => x && x !== 'en').concat(Object.keys(DRAFTS));
  const todo = [...new Set(list)];
  await Promise.all([0, 1, 2, 3].map(async () => {
    const pg = await ctx.newPage(); let html = '';
    await pg.route('**/__share-card', r => r.fulfill({ contentType: 'text/html; charset=utf-8', body: html })); // same origin, so the site's fonts load
    while (todo.length) {
      const u = todo.shift(), lang = u.startsWith('en/') ? 'en' : 'ar'; let p = DRAFTS[u];
      if (!p) {
        const h = await (await ctx.request.get(`${S}/${u}/`)).text(), m = (h.match(/<main[\s\S]*<\/main>/) || [''])[0];
        const pic = [...m.matchAll(/<img[^>]+src="([^"]+\.webp)"/g)].map(x => x[1]).find(x => !/icon/.test(x));
        p = { h1: m.match(/<h1[^>]*>([\s\S]*?)<\/h1>/)[1].replace(/<br[^>]*>/g, ' ').replace(/<(?!\/?em\b)[^>]+>/g, ''), th: (m.match(/th-(\w+)/) || [])[1], img: pic || A + 'assets/home/hero.webp' };
      }
      html = card({ ...p, lang }); await pg.goto(S + '/__share-card', { waitUntil: 'load' });
      await pg.evaluate(() => Promise.all([document.fonts.ready, ...[...document.images].map(i => i.decode())]));
      const bad = await pg.evaluate(() => { const h = document.querySelector('h1').getBoundingClientRect(); return h.top < 130 || h.bottom > 545; });
      if (bad) console.log('tight', u);
      await pg.screenshot({ path: `${out}/${lang}-${u.replace(/^en\//, '').replace(/\//g, '-')}.jpg`, type: 'jpeg', quality: 80 });
    }
  }));
  await b.close(); console.log(fs.readdirSync(out).length, 'images');
})();
