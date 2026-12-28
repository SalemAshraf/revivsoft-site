"""Builds the ten product pages (5 products, Arabic + English) into dist/."""
import json, os, re, sys
from lib import *
import content
IDS = {'sakn-desk': (274, 230), 'tibops': (281, 237), 'afrad': (251, 207), 'gamedesk': (265, 221), 'confirmship': (256, 212)}
WA = 'https://wa.me/201098971853'

def page(fn, L):
    t = lambda a, e: (a, e)[L]
    d = fn(t); n = d['name']; url = 'https://' + d['domain']
    ext = f'target="_blank" rel="noopener"'
    cons = t('احجز استشارة مجانية', 'Book a free consultation')
    head = lambda h, p='': f'<div class="hd"><h2>{h}</h2>{f"<p>{p}</p>" if p else ""}</div>'
    tabs = ''.join(f'<button type="button" role="tab" id="t{i}" aria-controls="p{i}" aria-selected="{"true" if i == 0 else "false"}"{"" if i == 0 else " tabindex=-1"}>{ic(k)}<span>{a}</span></button>' for i, (k, a, b, v) in enumerate(d['tabs']))
    pans = ''.join(f'<div class="tpn" role="tabpanel" id="p{i}" aria-labelledby="t{i}"{"" if i == 0 else " hidden"}><p>{b}</p><div class="vw{" two" if "class=\"ph" in v else ""}" aria-hidden="true">{v}</div></div>' for i, (k, a, b, v) in enumerate(d['tabs']))
    pr = ''.join(f'<article class="cd c{(3, 3, 6)[i]}"><div class="t"><h3>{a}</h3><p>{b}</p></div><div class="v" aria-hidden="true">{v}</div></article>' for i, (a, b, v) in enumerate(d['probs']))
    ring86 = f'<div class="rg">{ring(86, "var(--ac)", "rgba(255,255,255,.1)")}<b>86%</b></div>'
    stp = ''.join(f'<li><span class="nm">{i+1}</span><div class="mv" aria-hidden="true">{ring86 if v == "RING86" else v}</div><h3>{a}</h3><p>{b}</p></li>' for i, (a, b, v) in enumerate(d['steps']))
    fit = ''.join(f'<label><input type="checkbox"><i>{IC["ck"]}</i><span>{x}</span></label>' for x in d['fit'])
    faq = ''.join(f'<details{" open" if i == 0 else ""}><summary>{q}</summary><p>{a}</p></details>' for i, (q, a) in enumerate(d['faq']))
    rel = ''.join(f'<a href="../{u}">{x} {IC["arr"]}</a>' for u, x in d['rel'] + [('work/', t('أعمالنا', 'Our work'))])
    shot = f'product/site-{d["slug"]}-{"ar" if L == 0 or d["slug"] == "gamedesk" else "en"}.webp'
    h1 = d['h1']
    (ik, ia, ib), (jk, ja, jb) = d['fa'], d['fc']
    return f'''<div class="rvp rvp-{d["slug"]}">
<section class="hero"><div class="w"><div class="g"><div><span class="tag"><img src="{A}{d["icon"]}" alt="" width="36" height="36">{d["kick"]}</span><h1{' class="lg"' if L else ''}>{h1}</h1><p class="ld">{d["lead"]}</p><div class="cta"><a class="b p" href="{url}" {ext}>{t("شاهد الموقع على الحقيقة", "See the live site")} {IC["ext"]}</a><a class="b" href="../contact/">{cons}</a></div></div>
<div class="stage" aria-hidden="true">{d["hero"]}{d["phone"]}<div class="fl a">{ic(ik)}<div><b>{ia}</b>{ib}</div></div><div class="fl c">{ic(jk)}<div><b>{ja}</b>{jb}</div></div></div></div>
<div class="pl"><em>{d["strip"][0]}</em>{"".join(f"<span>{a}{b}</span>" for a, b in d["strip"][1])}</div></div></section>
<section><div class="w">{head(d["th"], d["tp"])}<div class="tabs"><div class="tl" role="tablist" aria-label="{t("المميزات", "Features")}">{tabs}</div><div class="tps">{pans}</div></div></div></section>
<section class="z"><div class="w">{head(d["ph2"], d["pp"])}<div class="bn">{pr}</div></div></section>
<section class="z"><div class="w">{head(d["wh"])}<ul class="who">{"".join(f"<li>{ic(k)}{x}</li>" for k, x in d["who"])}</ul></div></section>
<section class="z"><div class="w">{head(t("كيف تبدأ؟ <em>أربع خطوات</em>", "How to start: <em>four steps</em>"))}<ol class="stp">{stp}</ol></div></section>
<section class="z"><div class="w"><div class="fit" data-t="{t("كل ما علّمت عليه يظهر هنا", "Your answer appears here")}|{t("يناسب جزءًا من عملك", "It fits part of your work")}|{t(f"{n} مناسب لك", f"{n} fits you")}"><div class="l"><h2>{t("هل هذا هو النظام <em>الذي تحتاجه؟</em>", "Is this the system <em>you need?</em>")}</h2><p>{d["fp"]}</p><div class="fl5">{fit}</div></div><div class="r" aria-live="polite"><div class="rg">{ring(0, "#fff", "rgba(255,255,255,.2)", id='class="fr"')}<b><span class="fn">{t("0 من 5", "0 of 5")}</span><small>{t("تنطبق عليك", "apply to you")}</small></b></div><h3 class="ft">{t("علّم على ما يحدث عندك", "Tick what is true for you")}</h3><p class="f0">{t("والنتيجة تظهر هنا مباشرة.", "The answer appears here right away.")}</p><p class="f1" hidden>{d["r1"]}</p><p class="f2" hidden>{d["r2"]}</p><a class="b" href="../contact/">{cons}</a></div></div>
<div class="nt">{ic("info")}<p><b>{t("متى لا تحتاجه؟", "When this is the wrong tool")}</b> {d["nt"]}</p></div></div></section>
<section class="z"><div class="w fq"><div><h2>{t("أسئلة <em>شائعة</em>", "Common <em>questions</em>")}</h2><p>{t("لم تجد إجابتك؟ راسلنا على واتساب.", "Did not find your answer? Message us on WhatsApp.")}</p><a class="b" href="{WA}" {ext}>{t("تواصل عبر واتساب", "Chat on WhatsApp")}</a><div class="rl">{rel}</div></div><div class="qs">{faq}</div></div></section>
<section class="end"><div class="w"><div class="fin"><div class="l"><h2>{t(f"شاهد {n}<br>على الحقيقة", f"See {n}<br>for real")}</h2><p>{d["fin"]}</p><div class="cta"><a class="b p" href="{url}" {ext}>{t(f"افتح موقع {n}", f"Open the {n} site")} {IC["ext"]}</a><a class="b" href="../contact/">{cons}</a></div></div><a class="win" href="{url}" {ext} tabindex="-1" aria-hidden="true"><div class="wb"><i></i><i></i><i></i><span>{d["domain"]}</span></div><img src="{A}{shot}" alt="" width="1040" height="699" loading="lazy"></a></div></div></section>
</div>'''

if __name__ == '__main__':
    os.makedirs('dist', exist_ok=True)
    for fn in content.ALL:
        for L in (0, 1):
            slug = fn(lambda a, e: (a, e)[L])['slug']
            h = page(fn, L)
            open(f'dist/{IDS[slug][L]}.html', 'w').write(h)
            print(IDS[slug][L], slug, L, len(h.encode()))
