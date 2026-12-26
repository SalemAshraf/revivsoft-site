"""Builds content/{ar,en}/*.html and content/manifest.json from pages_ar.py and pages_en.py.

Run: python3 tools/build_content.py
Placeholders resolved at install time: {{theme}} child theme URL, {{parent}} parent theme URL, {{u}} site root for the language.
"""
import json
from pathlib import Path

import pages_ar
import pages_en

ROOT = Path(__file__).resolve().parent.parent / "content"
WA = "https://wa.me/201098971853"


def arrow(lang):
    return "←" if lang == "ar" else "→"


def ctas(p, primary="{{u}}contact/"):
    t = p["t"]
    return (f'<div class="cta-row"><a class="btn primary lg" href="{primary}">{t["cta"]}</a>'
            f'<a class="btn ghost lg" href="{WA}" target="_blank" rel="noopener">{t["wa"]}</a></div>')


def checks(items):
    return '<ul class="chk">' + "".join(f"<li>{i}</li>" for i in items) + "</ul>"


def faq(items):
    return '<div class="faq">' + "".join(
        f"<details><summary>{q}</summary><p>{a}</p></details>" for q, a in items) + "</div>"


def steps(items):
    return '<ol class="steps">' + "".join(
        f'<li class="step"><span class="n" aria-hidden="true">{i}</span><h3>{h}</h3><p>{b}</p></li>'
        for i, (h, b) in enumerate(items, 1)) + "</ol>"


def table(rows):
    head = "".join(f'<th scope="col">{c}</th>' for c in rows[0])
    body = "".join(f'<tr><th scope="row">{r[0]}</th>' + "".join(f"<td>{c}</td>" for c in r[1:]) + "</tr>" for r in rows[1:])
    return f'<div class="rx-scroll" tabindex="0"><table class="rx-tbl"><thead><tr>{head}</tr></thead><tbody>{body}</tbody></table></div>'


def faq_section(p):
    t = p["t"]
    return (f'<section class="sec"><div class="wrap rx-side"><div><h2>{t["faq_h"]}</h2>'
            f'<div class="rx-card"><b>{t["ask_h"]}</b><p>{t["ask_p"]}</p><a class="btn" href="{WA}" target="_blank" rel="noopener">{t["wa"]}</a></div></div>'
            f'{faq(p["faq"])}</div></section>')


def end(p):
    return f'<section class="cta-sec" id="contact"><div class="wrap"><h2>{p["end"]}</h2>{ctas(p)}</div></section>'


def phero(p):
    return (f'<section class="phero"><div class="wrap"><p class="eyebrow">{p["eyebrow"]}</p>'
            f'<h1>{p["h1"]}</h1><p class="lead">{p["lead"]}</p>{ctas(p) if p.get("hero_cta", True) else ""}</div></section>')


def service(p):
    t = p["t"]
    out = [phero(p)]
    out.append(f'<section class="sec"><div class="wrap"><p class="lead2">{p["intro"]}</p>'
               f'<div class="dpgrid"><div><h2 class="h2s">{t["who"]}</h2>{checks(p["who"])}</div>'
               f'<div><h2 class="h2s">{t["inc"]}</h2>{checks(p["inc"])}</div></div></div></section>')
    out.append(f'<section class="sec alt"><div class="wrap"><h2>{p["cmp_h"]}</h2><p class="sub">{p["cmp_p"]}</p>{table(p["cmp"])}</div></section>')
    if p.get("extra"):
        out.append(f'<section class="sec"><div class="wrap"><h2>{p["extra_h"]}</h2><p class="sub">{p["extra_p"]}</p><div class="pcards2">'
                   + "".join(f'<article class="pcard2"><h3>{h}</h3><p>{b}</p></article>' for h, b in p["extra"]) + "</div></div></section>")
    out.append(f'<section class="sec"><div class="wrap"><h2>{t["how"]}</h2>{steps(p["steps"])}</div></section>')
    out.append(faq_section(p))
    out.append('<section class="sec"><div class="wrap"><div class="rx-links">' + "".join(
        f'<a class="link" href="{{{{u}}}}{s}/">{n}</a>' for s, n in p["links"]) + "</div></div></section>")
    out.append(end(p))
    return "\n".join(out)


def article(p):
    body = "".join(f'<h2 class="h2s">{h}</h2>' + "".join(x if x.startswith("<") else f'<p class="pp">{x}</p>' for x in ps) for h, ps in p["body"])
    if p.get("table"):
        body = f'<h2 class="h2s">{p["table_h"]}</h2>{table(p["table"])}' + body
    links = '<div class="svclinks">' + "".join(f'<a class="link" href="{{{{u}}}}{s}/">{n}</a>' for s, n in p["links"]) + "</div>"
    return (phero({**p, "hero_cta": False}) + f'\n<section class="sec"><div class="wrap"><p class="lead2">{p["intro"]}</p>{body}{links}</div></section>\n' + end(p))


SVG_BAG = '<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linejoin="round" stroke-linecap="round" aria-hidden="true"><path d="M10 17h28l-2.5 24h-23z"/><path d="M17 21v-6a7 7 0 0 1 14 0v6"/></svg>'
SVG_WATCH = '<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linejoin="round" stroke-linecap="round" aria-hidden="true"><circle cx="24" cy="24" r="11"/><path d="M24 18v6l4 3M18 14l1-8h10l1 8M18 34l1 8h10l1-8"/></svg>'
SVG_LAMP = '<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linejoin="round" stroke-linecap="round" aria-hidden="true"><path d="M17 7h14l6 17H11zM24 24v16M16 41h16"/></svg>'
SVG_SEARCH = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>'


def home(p):
    t, lang = p["t"], p["lang"]
    a = arrow(lang)
    s = p["scr"]
    go = f'<span class="go">{t["more"]} {a}</span>'
    shop = (f'<div class="rx-scr" aria-hidden="true"><div class="bar"><span>{s["shop"]}</span><span>{s["cart"]}</span></div><div class="rx-prods">'
            + "".join(f'<div><i>{svg}</i><b>{n}</b>{pr}</div>' for svg, (n, pr) in zip((SVG_BAG, SVG_WATCH, SVG_LAMP), s["prods"]))
            + f'</div><div class="rx-pay">{s["total"]}<span>{s["pay"]}</span></div></div>')
    edit = (f'<div class="rx-scr" aria-hidden="true"><div class="bar"><span>{s["edit"]}</span><span>AR / EN</span></div><div class="rx-edit"><ul>'
            + "".join(f'<li{" class=on" if i == 0 else ""}>{x}</li>' for i, x in enumerate(s["pages"]))
            + f'</ul><div><div class="rx-blk on"><b>{s["blk"][0]}</b>{s["blk"][1]}</div><div class="rx-blk">{s["blk"][2]}</div><div class="rx-blk">{s["blk"][3]}</div></div></div></div>')
    phone = (f'<div class="rx-phone" aria-hidden="true"><div><b>{s["app"]}</b><ul>'
             + "".join(f"<li>{n}<em>{st}</em></li>" for n, st in s["orders"]) + "</ul></div></div>")
    serp = (f'<div class="rx-scr" aria-hidden="true"><div class="rx-q">{SVG_SEARCH}{s["q"]}</div>'
            f'<div class="rx-res on"><small>{s["url"]}</small><b>{s["r1"]}</b>{s["r1d"]}</div>'
            f'<div class="rx-res"><small>example.com</small><b>{s["r2"]}</b></div></div>')
    tiles = "".join(
        f'<a class="rx-tile{" rx-aurora" if i == 2 else ""}" href="{{{{u}}}}{slug}/"><h3>{h}</h3><p>{b} {go}</p>{scr}</a>'
        for i, ((slug, h, b), scr) in enumerate(zip(p["tiles"], (shop, edit, phone, serp))))
    mini = "".join(f'<a href="{{{{u}}}}{slug}/"><b>{h}</b><span>{b}</span></a>' for slug, h, b in p["mini"])
    fan = "".join(f'<a href="{{{{u}}}}{slug}/"><img src="{{{{parent}}}}/assets/{ic}" alt="" width="56" height="56" loading="lazy"><h3>{n}</h3><small>{c}</small><p>{b}</p></a>'
                  for slug, ic, n, c, b in p["products"])
    plans = ""
    for i, (n, old, new, feats) in enumerate(p["plans"]):
        pop = i == 1
        plans += (f'<article class="plan{" pop" if pop else ""}">' + (f'<span class="badge">{t["pop"]}</span>' if pop else "")
                  + f'<h3>{n}</h3><div class="price"><s>{old}</s><b>{new}</b><span>{t["per"]}</span></div>{checks(feats).replace(" class=\"chk\"", "")}'
                  f'<a class="btn {"primary" if pop else "ghost"}" href="{WA}?text=Hosting%20{n}" target="_blank" rel="noopener">{t["order"]}</a></article>')
    brands = "".join(f'<a class="br-link" href="{{{{u}}}}branding/{slug}/"><figure class="br-hcard"><img src="{{{{parent}}}}/assets/board-{im}.webp" alt="{t["brand_alt"]} {n}" width="1000" height="1250" loading="lazy"><figcaption><h3>{n}</h3><p>{b}</p></figcaption></figure></a>'
                     for slug, im, n, b in p["brands"])
    w = p["why"]
    return f'''<section class="rx-hero"><div class="wrap"><p class="rx-chip">{p["chip"]}</p>
<h1>{p["h1"]}</h1><p class="lead">{p["lead"]}</p>{ctas(p)}<p class="rx-assure">{p["assure"]}</p>
<div class="rx-stage"><div class="rx-float dk"><small>{p["f1"][0]}</small><strong>{p["f1"][1]}</strong><small>{p["f1"][2]}</small></div>
<div class="rx-float"><small>{p["f2"][0]}</small><strong>{p["f2"][1]}</strong><small>{p["f2"][2]}</small></div>
<div class="rx-window"><img src="{{{{theme}}}}/assets/img/sakn-dashboard.webp" srcset="{{{{theme}}}}/assets/img/sakn-dashboard-720.webp 720w, {{{{theme}}}}/assets/img/sakn-dashboard.webp 1440w" sizes="(max-width:760px) 94vw, 1020px" alt="{p["shot"]}" width="1440" height="900" fetchpriority="high"></div></div></div></section>
<section class="sec rx"><div class="wrap"><div class="rx-head"><h2>{p["ask_h"]}</h2></div><ul class="rx-voices">{"".join(f"<li>{x}<b>{y}</b></li>" for x, y in p["asks"])}</ul>
<div class="rx-answer"><strong>{p["answer"]}</strong><a class="btn" href="{{{{u}}}}contact/">{t["cta"]}</a></div></div></section>
<section class="sec alt" id="services"><div class="wrap"><div class="rx-head"><h2>{p["svc_h"]}</h2><p>{p["svc_p"]}</p></div><div class="rx-bento">{tiles}</div><div class="rx-mini">{mini}</div></div></section>
<section class="sec rx" id="products"><div class="wrap"><div class="rx-head"><h2>{p["prod_h"]}</h2><p>{p["prod_p"]}</p></div><div class="rx-fan">{fan}</div></div></section>
<section class="sec alt" id="process"><div class="wrap"><div class="rx-head"><h2>{p["proc_h"]}</h2></div>{steps(p["steps"])}</div></section>
<section class="sec rx"><div class="wrap rx-split"><div><h2>{w["h"]}</h2><ul class="rx-ben">{"".join(f"<li><h3>{h}</h3><p>{b}</p></li>" for h, b in w["items"])}</ul></div>
<div class="rx-proof"><div class="rx-paper"><h3>{w["paper"]}</h3><dl>{"".join(f"<div><dt>{k}</dt><dd>{v}</dd></div>" for k, v in w["rows"])}</dl><p class="rx-tot">{w["tot"]}</p></div></div></div></section>
<section class="sec alt" id="hosting"><div class="wrap"><div class="rx-head"><h2>{p["host_h"]}</h2><p>{p["host_p"]}</p></div><div class="plans">{plans}</div><div class="rx-links"><a class="link" href="{{{{u}}}}hosting/">{t["cmp_plans"]} {a}</a></div></div></section>
<section class="sec rx" id="branding"><div class="wrap"><div class="rx-head"><h2>{p["br_h"]}</h2><p>{p["br_p"]}</p></div><div class="br-home">{brands}</div>
<div class="rx-paths" id="partners"><span class="dk"><img src="{{{{parent}}}}/assets/partner-shopify-trim.webp" alt="Shopify Partner" width="46" height="44" loading="lazy"></span><span><img src="{{{{parent}}}}/assets/partner-meta.webp" alt="Meta Business Partner" width="111" height="44" loading="lazy"></span></div></div></section>
{faq_section(p)}
{end(p)}'''


def main():
    manifest = {"new": [], "replace": [], "edit": []}
    for mod in (pages_ar, pages_en):
        lang = mod.LANG
        (ROOT / lang).mkdir(parents=True, exist_ok=True)
        for slug, p in mod.PAGES.items():
            p = {**p, "t": {**mod.T, **p.get("t", {})}, "lang": lang}
            html = {"home": home, "service": service, "article": article, "raw": lambda q: q["html"] + faq_section(q) + end(q)}[p["kind"]](p)
            (ROOT / lang / f"{slug}.html").write_text(html + "\n", encoding="utf-8")
            entry = {"lang": lang, "slug": "" if slug == "home" else slug, "file": f"{lang}/{slug}.html",
                     "page_title": p["name"], "title": p["title"], "description": p["desc"]}
            manifest["new" if p.get("new") else "replace"].append(entry)
        for slug, e in mod.EDITS.items():
            manifest["edit"].append({"lang": lang, "slug": slug, **e})
    (ROOT / "manifest.json").write_text(json.dumps(manifest, ensure_ascii=False, indent=1) + "\n", encoding="utf-8")
    print({k: len(v) for k, v in manifest.items()})


if __name__ == "__main__":
    main()
