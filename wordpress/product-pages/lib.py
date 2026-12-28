"""Building blocks for the product pages: icons and small HTML "screens"."""
A = '/wp-content/themes/reviv-theme/assets/'

def I(d):
    return f'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{d}</svg>'

IC = {k: I(v) for k, v in {
    'chat': '<path d="M20 12a8 8 0 0 1-11.6 7.1L4 20l1-4.2A8 8 0 1 1 20 12Z"/><path d="m8.8 12 2.2 2.2 4.2-4.4"/>',
    'sync': '<path d="M4 9a8 8 0 0 1 14-3l2 2M20 15a8 8 0 0 1-14 3l-2-2"/><path d="M20 3v5h-5M4 21v-5h5"/>',
    'truck': '<path d="M3 6h11v10H3zM14 9h4l3 3.5V16h-7z"/><circle cx="7.5" cy="17.5" r="1.8"/><circle cx="17" cy="17.5" r="1.8"/>',
    'cart': '<path d="M3 4h2.5l2.2 11h10l2-8H6.3"/><circle cx="9" cy="19" r="1.5"/><circle cx="16.5" cy="19" r="1.5"/>',
    'bars': '<path d="M4 20V10M10 20V4M16 20v-8M21 20H3"/>',
    'ck': '<path d="m5 12.5 4.5 4.5L19 7.5"/>',
    'arr': '<path d="M19 12H5m6-6-6 6 6 6"/>',
    'ext': '<path d="M17 17 7 7m0 8V7h8"/>',
    'store': '<path d="M4 9.5 5.5 4h13L20 9.5M5 10v10h14V10M4 9.5a2.7 2.7 0 0 0 5.3 0 2.7 2.7 0 0 0 5.4 0 2.7 2.7 0 0 0 5.3 0M10 20v-5h4v5"/>',
    'box': '<path d="M12 3 4 7v10l8 4 8-4V7zM4 7l8 4 8-4M12 11v10"/>',
    'boxx': '<path d="M12 3 4 7v10l8 4 8-4V7zM4 7l8 4 8-4M12 11v10"/><path d="m17 2 4 4m0-4-4 4" stroke-width="2.4"/>',
    'info': '<circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 7.8v.1"/>',
    'user': '<circle cx="12" cy="8" r="4"/><path d="M4.5 20.500c1-4 4-5.5 7.5-5.500s6.5 1.5 7.5 5.5"/>',
    'users': '<circle cx="9" cy="8.5" r="3.5"/><path d="M2.5 20c.6-3.8 3-5.5 6.5-5.500s5.9 1.7 6.5 5.500M16 5.300a3.5 3.5 0 0 1 0 6.400M18 14.900c2 .7 3.1 2.4 3.5 5.1"/>',
    'home': '<path d="m3 11 9-7 9 7M5.5 9.500V20h13V9.500M10 20v-6h4v6"/>',
    'cal': '<rect x="3.5" y="5" width="17" height="15.5" rx="3"/><path d="M3.5 10h17M8 3v4M16 3v4"/>',
    'calx': '<rect x="3.5" y="5" width="17" height="15.5" rx="3"/><path d="M3.5 10h17M8 3v4M16 3v4M9.8 13l4.4 4.400m0-4.4-4.4 4.4"/>',
    'doc': '<path d="M6 3h8l5 5v13H6zM14 3v5h5M9 13h7M9 17h5"/>',
    'key': '<circle cx="8" cy="15" r="4.5"/><path d="m11.3 11.7 8.2-8.200M16 7l3 3"/>',
    'bell': '<path d="M6 16v-5a6 6 0 1 1 12 0v5l1.5 2h-15zM10 21h4"/>',
    'clock': '<circle cx="12" cy="12" r="9"/><path d="M12 7v5.500l3.5 2"/>',
    'cash': '<rect x="2.5" y="6" width="19" height="12.5" rx="2.5"/><circle cx="12" cy="12.2" r="2.8"/><path d="M6 9.500v.1M18 15v.1"/>',
    'layers': '<path d="m12 3 9 5-9 5-9-5zM3 12.500l9 5 9-5M3 17l9 5 9-5"/>',
    'pad': '<path d="M7.5 7h9a5 5 0 0 1 5 5.300l-.3 3.700a2.5 2.5 0 0 1-4.5 1.200L15.3 15H8.700l-1.4 2.200A2.5 2.5 0 0 1 2.8 16l-.3-3.700A5 5 0 0 1 7.5 7ZM7 10v3M5.5 11.500h3M16 10.500v.1M18 12.500v.1"/>',
    'cup': '<path d="M5 8h12v7a5 5 0 0 1-5 5h-2a5 5 0 0 1-5-5zM17 10h1.500a2.5 2.5 0 0 1 0 5H17M8.5 2.500v2.500M13 2.500v2.5"/>',
    'off': '<path d="M3 3l18 18M8.5 15.500a5 5 0 0 1 6 -.6M5 12a10 10 0 0 1 4-2.400M13 9a10 10 0 0 1 6 3M2 8.500A15 15 0 0 1 6 6M10.5 5A15 15 0 0 1 22 8.500M12 19.500v.1"/>',
    'phone': '<rect x="6.5" y="2.5" width="11" height="19" rx="3"/><path d="M11 18.500h2"/>',
    'branch': '<circle cx="12" cy="5" r="2.5"/><circle cx="5" cy="19" r="2.5"/><circle cx="19" cy="19" r="2.5"/><path d="M12 7.500V12M5 16.500V14a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v2.5"/>',
    'lock': '<rect x="5" y="10.5" width="14" height="10" rx="2.5"/><path d="M8 10.500V8a4 4 0 0 1 8 0v2.5"/>',
    'globe': '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c5 5.5 5 12.5 0 18M12 3c-5 5.5-5 12.5 0 18"/>',
    'note': '<path d="M5 3h14v18H5zM9 3v18M12 8h4M12 12h4"/>',
    'heart': '<path d="M3 12h4l2.5-6 4 12 2.5-6h5"/>',
}.items()}

def ic(k): return f'<span class="ic">{IC[k]}</span>'

def ring(v, c='var(--dk)', tr='var(--sf)', w=10, id=''):
    return (f'<svg viewBox="0 0 100 100" width="100%" height="100%" aria-hidden="true"><circle cx="50" cy="50" r="42" fill="none" stroke="{tr}" stroke-width="{w}"/>'
            f'<circle {id} cx="50" cy="50" r="42" fill="none" stroke="{c}" stroke-width="{w}" stroke-linecap="round" stroke-dasharray="{v*2.639:.1f} 264" transform="rotate(-90 50 50)"/></svg>')

def st(txt, c=''): return f'<span class="st {c}">{txt}</span>'

# ---- screens ---------------------------------------------------------------
def window(domain, body, cls=''):
    return f'<div class="win {cls}"><div class="wb"><i></i><i></i><i></i><span>{domain}</span></div><div class="pn">{body}</div></div>'

def kpis(items):
    return '<div class="kp">' + ''.join(f'<div{" class=gr" if i == 0 else ""}>{a}<b>{b}</b></div>' for i, (a, b) in enumerate(items)) + '</div>'

def rows(items, cols=''):
    return ''.join(f'<div class="tr {cols}">' + ''.join(f'<b>{c}</b>' if k == 0 else (f'<span>{c}</span>' if isinstance(c, str) else st(*c)) for k, c in enumerate(r)) + '</div>' for r in items)

def kanban(cols):
    return '<div class="kb">' + ''.join(f'<div><h6>{n}<i>{c}</i></h6>' + ''.join(f'<p><b>{a}</b>{b}</p>' for a, b in cards) + '</div>' for n, c, cards in cols) + '</div>'

def phone(title, sub, letter, body, cls=''):
    return f'<div class="ph {cls}"><div class="scr"><div class="wh"><i>{letter}</i><div>{title}<small>{sub}</small></div></div><div class="ch">{body}</div></div></div>'

def bubble(t, btns=(), me=False):
    b = '<div class="bt">' + ''.join(f'<span>{x}</span>' for x in btns) + '</div>' if btns else ''
    return f'<div class="bb{" me" if me else ""}">{t}{b}</div>'

def pcard(title, lines, foot=''):
    return f'<div class="pc"><b>{title}</b>' + ''.join(f'<span>{a}<u>{b}</u></span>' for a, b in lines) + foot + '</div>'

def flow(items):
    return '<ul class="fw">' + ''.join(f'<li>{ic(i)}{t}<small>{m}</small></li>' for i, t, m in items) + '</ul>'

def sheet(title, body, tag=''):
    return f'<div class="sh"><div class="shh"><b>{title}</b>{tag}</div>{body}</div>'

def lst(items):
    """rows: title, sub, status or plain value"""
    return ''.join(f'<div class="ln"><div><b>{a}</b><small>{b}</small></div>{st(*c) if isinstance(c, tuple) else f"<strong>{c}</strong>"}</div>' for a, b, c in items)

def meters(items):
    return ''.join(f'<div class="mt"><span>{a}<b>{b}</b></span><i><u style="width:{p}%"></u></i></div>' for a, b, p in items)

def cells(items):
    return '<div class="cl">' + ''.join(f'<div class="{c}"><b>{a}</b>{b}</div>' for a, b, c in items) + '</div>'

def chart(v, lab, hs, days):
    r = f'<div class="rg">{ring(v)}<b>{v}%<small>{lab}</small></b></div>' if v is not None else ''
    return (f'<div class="rp{"" if r else " nr"}">{r}<div><div class="br">' + ''.join(f'<i class="{"h" if k == len(hs)-1 else ""}" style="height:{h}%"></i>' for k, h in enumerate(hs)) +
            '</div><div class="dy">' + ''.join(f'<span>{d}</span>' for d in days) + '</div></div></div>')

def cmp(i1, t1, i2, t2):
    return f'<div class="cmp"><div class="bx">{IC[i1]}{t1}</div><span class="ar">{IC["arr"]}</span><div class="bx ok">{IC[i2]}{t2}</div></div>'

def ms(items):
    return '<div class="ms">' + ''.join(f'<div><i></i>{a}<small>{b}</small></div>' for a, b in items) + '</div>'

def link(*imgs):
    return '<div class="lk">' + '<i></i>'.join(f'<span>{x}</span>' for x in imgs) + '</div>'

def typ(tag): return f'<div class="tp"><i></i><i></i><i></i><b>{tag}</b></div>'

def img(f, cls='', w=36): return f'<img src="{A}{f}" alt="" width="{w}" height="{w}" loading="lazy">'
