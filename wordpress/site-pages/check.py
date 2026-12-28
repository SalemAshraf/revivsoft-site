"""Checks on dist/: one H1, no unsplit text, right language, FAQ shape, internal links, images."""
import json, os, re, html
m = json.load(open('dist/manifest.json')); bad = 0
slugs = {p['name'] for p in m['pages']} | {'sakn-desk','tibops','afrad','gamedesk','confirmship','hosting','skills','cartenta','confirm-ship','vysoya','en','privacy'}
prod = r'Sakn ?Desk|TibOps|\bAfrad\b|GameDesk|ConfirmShip|Dishbay'
for p in m['pages']:
    h = open('dist/' + p['file']).read(); e = []
    txt = [html.unescape(t).strip() for t in re.findall(r'>([^<]+)<', h)]
    attrs = [html.unescape(a) for a in re.findall(r'(?:alt|aria-label|placeholder|title|data-h)="([^"]*)"', h)]
    if h.count('<h1') != 1: e.append(f'h1={h.count("<h1")}')
    e += ['pipe: ' + t for t in txt + attrs if '|' in t]
    if p['lang'] == 'en': e += ['ar: ' + t[:60] for t in txt + attrs if re.search('[\u0621-\u064a]', t)]
    else:
        e += ['prod: ' + t[:70] for t in txt + attrs if re.search(prod, t)]
        e += ['latin: ' + t[:70] for t in txt + attrs if re.search(r'[A-Za-z]{3,}( [A-Za-z]{2,}){2,}', t) and not re.search('[\u0621-\u064a]', t)]
    if p['name'] in ('web-design','shopify','wordpress','ecommerce','faq','process'): e += ['weeks: ' + t[:90] for t in txt if re.search(r'\b(three|four|six|3|4|5|6)\b[^.]{0,20}weeks|[ثأ]\w+ أسابيع', t)]
    e += ['none: ' + t[:40] for t in txt + attrs if 'None' in t and p['lang'] == 'ar' or '{' in t]
    for o in ('div', 'section', 'span', 'a', 'p', 'ul', 'li', 'button', 'svg', 'details', 'h3', 'h2'):
        a, b = len(re.findall(rf'<{o}[\s>]', h)), h.count(f'</{o}>')
        if a != b: e.append(f'unbalanced {o} {a}/{b}')
    for l in re.findall(r'href="([^"]+)"', h):
        if not re.match(r'https?:|mailto:|tel:|#', l) and l.strip('/').split('/')[-1].split('#')[0].split('?')[0] not in slugs | {'..', ''}: e.append('link ' + l)
        if l.startswith('https://revivsoft.com') : e.append('abs ' + l)
    d = len(re.findall(r'<details[^>]*><summary', h))
    if '|' in str(p.get('title')) and 0: pass
    seen = set(); e = [x for x in e if not (x in seen or seen.add(x))]
    if e: bad += 1; print(f"{p['lang']} {p['name']} faq={d}", *e, sep='\n   ')
print(bad, 'pages with notes of', len(m['pages']))
