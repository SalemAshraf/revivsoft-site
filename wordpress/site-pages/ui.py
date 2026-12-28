"""Shared parts of the site pages.

Every visible string is written once as "Arabic|English". build.py picks the
right half in the finished HTML (see pick), so page functions stay short.
Use t() where a string contains tags, because pick works on one text node.
"""
import os, re, sys
HERE = os.path.dirname(os.path.abspath(__file__))
sys.path.insert(0, os.path.join(HERE, '..', 'product-pages'))
from lib import *

L = 0                       # 0 Arabic, 1 English; set by build.py
H = A + 'home/'
WA = 'https://wa.me/201098971853'
EXT = 'target="_blank" rel="noopener"'
arr, ck = IC['arr'], IC['ck']
CONS = 'احجز استشارة مجانية|Book a free consultation'
WAT = 'تواصل عبر واتساب|Chat on WhatsApp'

def t(a, e): return (a, e)[L]

def pick(html):
    def one(m):
        s = m[1]
        if '|' not in s: return m[0]
        p = s.split('|')
        assert len(p) == 2, s
        return '>' + p[L].strip(' ') + '<' if s.strip() == s else '>' + p[L] + '<'
    return re.sub(r'>([^<>]*)(?=<)', lambda m: one(m)[:-1] if '|' in m[1] else m[0], html)

# ---- pictures ---------------------------------------------------------------
SITES = {'dishbay': 'dishbay.com', 'sakn-desk': 'sakndesk.com', 'tibops': 'clinic.sakndesk.com', 'afrad': 'afrad.sakndesk.com', 'gamedesk': 'gamedesk.sakndesk.com', 'confirmship': 'confirmship.sakndesk.com'}
PRODUCTS = {  # slug: colour class, icon, name, short line
    'dishbay': ('dish', 'home/dishbay-icon.svg', 'ديش باي|Dishbay', 'منيو QR وطلبات للمطاعم والكافيهات|QR menu and orders for restaurants'),
    'sakn-desk': ('sakn', 'sakn-icon.svg', 'سكن ديسك|Sakn Desk', 'CRM لشركات العقارات|CRM for real-estate companies'),
    'tibops': ('tib', 'tibops-icon.svg', 'طب أوبس|TibOps', 'نظام العيادات والمراكز الطبية|System for clinics and medical centres'),
    'afrad': ('afr', 'afrad-icon.webp', 'أفراد|Afrad', 'الموارد البشرية والحضور|HR and attendance'),
    'gamedesk': ('gam', 'gamedesk-icon.webp', 'جيم ديسك|GameDesk', 'إدارة كافيهات البلايستيشن|PlayStation café management'),
    'confirmship': ('con', 'confirmship-icon.svg', 'كونفيرم شيب|ConfirmShip', 'تأكيد الطلبات على واتساب|Order confirmation on WhatsApp')}
DIM = {'hero.webp': (2000, 1125), 'dishbay.webp': (1500, 938), 'gamedesk.webp': (1012, 812), 'dishbay-phone.webp': (400, 773), 'phone-clinic.webp': (480, 1057), 'phone-shop.webp': (480, 1057), 'sakn.webp': (1440, 900), 'tibops.webp': (1240, 861)}

def pic(src, w, h, alt='', eager=False, cls=''):
    return f'<img src="{src}" alt="{alt}" width="{w}" height="{h}"{f" class={cls}" if cls else ""}{" fetchpriority=high" if eager else " loading=lazy"} decoding="async">'

def bar(d): return f'<div class="wb"><i></i><i></i><i></i><span>{d}</span></div>' if d else ''

def site(slug, dom=True, eager=False, alt=''):
    """Browser window with the product's own website."""
    lang = 'ar' if L == 0 or slug in ('dishbay', 'gamedesk') else 'en'
    return f'<div class="sw">{bar(SITES[slug] if dom else "")}{pic(f"{A}product/site-{slug}-{lang}.webp", 1040, 699, alt, eager)}</div>'

def home(f, dom='', eager=False, alt=''):
    w, h = DIM[f]
    return f'<div class="sw">{bar(dom)}{pic(H + f, w, h, alt, eager)}</div>'

def app(slug, dom='', eager=False, alt=''):
    """Dashboard picture; the English pages show the English product site."""
    f = {'sakn-desk': 'sakn.webp', 'tibops': 'tibops.webp', 'dishbay': 'dishbay.webp'}.get(slug)
    return home(f, dom, eager, alt) if f and (L == 0 or slug == 'dishbay') else site(slug, bool(dom), eager, alt)

def mp(f, st='', eager=False):
    w, h = DIM[f]
    return f'<div class="mp" style="{st}">{pic(H + f, w, h, "", eager)}</div>'

def plat(xs, w=30): return ''.join(f'<img src="{H}platforms/{x}.svg" alt="" width="{w}" height="{w}" loading="lazy">' for x in xs)

# ---- text blocks -------------------------------------------------------------
def a(href, txt, cls='b', extra=''):
    e = f' {EXT}' if href.startswith('http') else ''
    return f'<a class="{cls}" href="{href}"{e}{extra}>{txt}</a>'

def cta(): return '<div class="cta">' + a('../contact/', f'<span>{CONS}</span>{arr}', 'b p') + a(WA, f'<span>{WAT}</span>') + '</div>'
def tag(i, x): return f'<span class="tag">{ic(i)}<span>{x}</span></span>'
def head(i, k, h1, ld, acts=None): return f'{tag(i, k)}<h1>{h1}</h1><p class="ld">{ld}</p>{cta() if acts is None else acts}'
def hd(h, p=''): return f'<div class="hd"><h2>{h}</h2>{f"<p>{p}</p>" if p else ""}</div>'
def sec(x, c='z', i=''): return f'<section class="{c}"{f" id={i}" if i else ""}><div class="w">{x}</div></section>'
def hero(x): return f'<section class="hero"><div class="w hc">{x}</div></section>'
def split(l, stage, h=560): return f'<section class="hero"><div class="w"><div class="g"><div>{l}</div><div class="stage" style="--h:{h}px" aria-hidden="true">{stage}</div></div></div></section>'
def lnk(x, href): return a(href, f'<span>{x}</span>{arr}', 'lnk')
def fl(i, a_, b, st): return f'<div class="fl" style="{st}">{ic(i)}<div><b>{a_}</b><span>{b}</span></div></div>'
def abs_(x, st): return f'<div class="abs" style="{st}" aria-hidden="true">{x}</div>'
def low(x): return abs_(x, 'bottom:28px;inset-inline:28px')
def kh(slug):
    c, icn, n, s = PRODUCTS[slug]
    return f'<div class="kh"><img src="{A + icn}" alt="" width="46" height="46" loading="lazy"><h3>{n}<small>{s}</small></h3></div>'
def pills(items, cls=''):
    """items: (text, href) links"""
    return f'<div class="chs {cls}">' + ''.join(a(h, x, 'chp') for x, h in items) + '</div>'
def filters(items, label):
    return f'<div class="chs c" data-filter role="group" aria-label="{t(*label.split("|"))}">' + ''.join(f'<button type="button" class="chp" data-v="{v}" aria-pressed="{"true" if i == 0 else "false"}">{x}</button>' for i, (v, x) in enumerate(items)) + '</div>'
def tile(cls, h, p, art, link=None, height=0, chips='', attr=''):
    return f'<div class="k {cls}"{f" style=--mh:{height}px" if height else ""}{attr}><h3>{h}</h3><p>{p}</p>{chips}{lnk(*link) if link else ""}{art}</div>'
def ckl(xs, no=False):
    m = I('<path d="M6 6l12 12M18 6 6 18"/>') if no else ck
    return f'<ul class="ck5{" no5" if no else ""}">' + ''.join(f'<li>{m}<span>{x}</span></li>' for x in xs) + '</ul>'
def kpp(i, b, p): return f'<div class="kpp">{ic(i)}<div><b>{b}</b><p>{p}</p></div></div>'
def who(xs): return '<ul class="who">' + ''.join(f'<li>{ic(k)}<span>{x}</span></li>' for k, x in xs) + '</ul>'
def steps(items): return '<ol class="stp">' + ''.join(f'<li><span class="nm">{i + 1}</span><div class="mv" aria-hidden="true">{v}</div><h3>{x}</h3><p>{y}</p></li>' for i, (x, y, v) in enumerate(items)) + '</ol>'
def tabs(items, label='المميزات|Features'):
    """items: icon, label, text, visual"""
    b = ''.join(f'<button type="button" role="tab" id="t{i}" aria-controls="p{i}" aria-selected="{"true" if i == 0 else "false"}"{"" if i == 0 else " tabindex=-1"}>{ic(k)}<span>{x}</span></button>' for i, (k, x, p, v) in enumerate(items))
    n = ''.join(f'<div class="tpn" role="tabpanel" id="p{i}" aria-labelledby="t{i}"{"" if i == 0 else " hidden"}><p>{p}</p><div class="vw{" two" if "class=\"ph" in v else ""}" aria-hidden="true">{v}</div></div>' for i, (k, x, p, v) in enumerate(items))
    return f'<div class="tabs"><div class="tl" role="tablist" aria-label="{t(*label.split("|"))}">{b}</div><div class="tps">{n}</div></div>'
def probs(items):
    n = len(items)
    c = {3: (3, 3, 6), 2: (3, 3), 4: (3, 3, 3, 3)}[n]
    return '<div class="bn">' + ''.join(f'<article class="cd c{c[i]}"><div class="t"><h3>{x}</h3><p>{p}</p></div><div class="v" aria-hidden="true">{v}</div></article>' for i, (x, p, v) in enumerate(items)) + '</div>'
def faq(qs, rel=(), intro='لم تجد إجابتك؟ راسلنا على واتساب.|Did not find your answer? Message us on WhatsApp.'):
    r = '<div class="rl">' + ''.join(f'<a href="{h}"><span>{x}</span> {arr}</a>' for h, x in rel) + '</div>' if rel else ''
    return sec(f'<div class="fq"><div><h2>{t("أسئلة <em>شائعة</em>", "Common <em>questions</em>")}</h2><p>{intro}</p>{a(WA, f"<span>{WAT}</span>")}{r}</div><div class="qs">{details(qs)}</div></div>')
def details(qs, n=1, attrs=None):
    return ''.join(f'<details{" open" if i < n else ""}{attrs[i] if attrs else ""}><summary>{q}</summary><p>{x}</p></details>' for i, (q, x) in enumerate(qs))
def end(h, p, v='', acts=None): return f'<section class="end"><div class="w"><div class="fin"><div class="l"><h2>{h}</h2><p>{p}</p>{acts or cta()}</div><div class="art1" aria-hidden="true">{v or home("hero.webp")}</div></div></div></section>'
def srp(q, ti, u, p): return f'<div class="srp"><div class="q"><span>{q}</span>{I("<circle cx=11 cy=11 r=7 /><path d=\'m16.500 16.500 4 4\'/>")}</div><small dir="ltr">{u}</small><b>{ti}</b><p>{p}</p></div>'
def xs(rs): return '<div class="xs">' + ''.join('<div>' + ''.join(f'<span{" class=r" if c.startswith("!") else ""}>{c.lstrip("!")}</span>' for c in r) + '</div>' for r in rs) + '</div>'
def chat(*bs, w=''): return f'<div class="bbz pad"{f" style=max-width:{w}px" if w else ""}>' + ''.join(bubble(*b) if isinstance(b, tuple) else (bubble(b[1:], me=True) if b[0] == '>' else bubble(b)) for b in bs) + '</div>'
def rng(n, lab): return f'<div class="rg">{ring(n, "var(--ac)", "rgba(255,255,255,.1)")}<b>{lab}</b></div>'
def icons(*ks): return '<div class="lk">' + '<i></i>'.join(f'<span>{IC[k] if k in IC else img(f"home/platforms/{k}.svg")}</span>' for k in ks) + '</div>'
def table(headr, rs): return '<div class="tbw"><table class="tb"><tr>' + ''.join(f'<th scope="col">{x}</th>' for x in headr) + '</tr>' + ''.join('<tr>' + ''.join(f'<td data-h="{t(*headr[i].split("|"))}">{c}</td>' for i, c in enumerate(r)) + '</tr>' for r in rs) + '</table></div>'
def fit(title, intro, items, r1, r2):
    it = ''.join(f'<label><input type="checkbox"><i>{ck}</i><span>{x}</span></label>' for x in items)
    tx = '|'.join([t('كل ما علّمت عليه يظهر هنا', 'Your answer appears here'), t('جزء من العمل ما زال يدويًا', 'Part of the work is still manual'), t('حان وقت النظام', 'It is time for a system')])
    return f'''<div class="fit" data-t="{tx}"><div class="l"><h2>{title}</h2><p>{intro}</p><div class="fl5">{it}</div></div><div class="r" aria-live="polite"><div class="rg">{ring(0, "#fff", "rgba(255,255,255,.2)", id='class="fr"')}<b><span class="fn">0 من 5|0 of 5</span><small>ما زالت يدوية|still manual</small></b></div><h3 class="ft">علّم على ما يحدث عندك|Tick what is true for you</h3><p class="f0">والنتيجة تظهر هنا مباشرة.|The answer appears here right away.</p><p class="f1" hidden>{r1}</p><p class="f2" hidden>{r2}</p>{a("../contact/", CONS)}</div></div>'''
