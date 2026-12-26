// node tools/og.js <path to white reviv-icon.svg>   (needs puppeteer-core and Chrome; set CHROME to its path)
const fs = require('fs'), path = require('path'), puppeteer = require('puppeteer-core');
const root = path.join(__dirname, '..'), icon = 'data:image/svg+xml;base64,' + fs.readFileSync(process.argv[2]).toString('base64');
const text = {
  home: ['شركة تصميم مواقع وبرمجيات', 'Web design and software company'],
  'web-design': ['تصميم مواقع في مصر والسعودية', 'Web design in Egypt and Saudi Arabia'],
  'seo-services': ['شركة سيو في مصر والسعودية', 'SEO in Egypt and Saudi Arabia'],
  shopify: ['تصميم متجر شوبيفاي', 'Shopify store design'],
  wordpress: ['تصميم مواقع ووردبريس للشركات', 'WordPress websites for companies'],
  ecommerce: ['تصميم متجر إلكتروني', 'Ecommerce website design'],
  'mobile-apps': ['تصميم تطبيقات موبايل وويب', 'Mobile and web app development'],
  'custom-software': ['برمجة أنظمة مخصصة للشركات', 'Custom software for companies'],
  'erp-systems': ['نظام ERP للشركات', 'ERP systems for companies'],
  hosting: ['استضافة مواقع في مصر', 'Web hosting in Egypt'],
  'saudi-arabia': ['مواقع وبرمجيات للشركات في السعودية', 'Software and web design for Saudi companies'],
  'shopify-vs-woocommerce': ['شوبيفاي ولا ووكومرس لمتجرك؟', 'Shopify or WooCommerce for your store?'],
};
(async () => {
  const browser = await puppeteer.launch({ executablePath: process.env.CHROME || '/usr/bin/google-chrome', args: ['--no-sandbox'] });
  const page = await browser.newPage(), tpl = fs.readFileSync(path.join(__dirname, 'og.html'), 'utf8'), tmp = path.join(__dirname, '.og.html');
  await page.setViewport({ width: 1200, height: 630 });
  for (const [slug, names] of Object.entries(text)) for (const [i, lang] of ['ar', 'en'].entries()) {
    fs.writeFileSync(tmp, tpl.replace('<!doctype html>', `<!doctype html><html lang="${lang}" dir="${i ? 'ltr' : 'rtl'}">`).replace('{{icon}}', icon).replace('{{brand}}', i ? 'Reviv Solutions' : 'ريفيف سوليوشنز').replace('{{h1}}', names[i]));
    await page.goto('file://' + tmp); await page.evaluate(() => document.fonts.ready);
    await page.screenshot({ path: path.join(root, 'assets/og', `${slug}-${lang}.jpg`), type: 'jpeg', quality: 82 });
  }
  fs.unlinkSync(tmp); await browser.close();
})();
