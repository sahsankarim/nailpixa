import re, html, json, sys
import pathlib
sys.path.insert(0, str(pathlib.Path(__file__).parent / "brand"))
from logo_build import NAIL, HEART

def inline(t):
    t = html.escape(t, quote=False)
    t = re.sub(r"\*\*(.+?)\*\*", r"<strong>\1</strong>", t)
    t = re.sub(r"\[(.+?)\]\((.+?)\)", r'<a href="\2">\1</a>', t)
    return t

def to_blocks(body):
    out, para, lst, ol = [], [], [], False
    def flush():
        nonlocal para, lst
        if para:
            out.append(f"<!-- wp:paragraph -->\n<p>{inline(' '.join(para))}</p>\n<!-- /wp:paragraph -->"); para = []
        if lst:
            tag = "ol" if ol else "ul"; attrs = ' {"ordered":true}' if ol else ""
            items = "".join(f"<!-- wp:list-item -->\n<li>{inline(i)}</li>\n<!-- /wp:list-item -->\n" for i in lst)
            out.append(f"<!-- wp:list{attrs} -->\n<{tag} class=\"wp-block-list\">{items}</{tag}>\n<!-- /wp:list -->"); lst = []
    for line in body.splitlines():
        s = line.strip()
        if not s: flush(); continue
        m = re.match(r"^(#{2,3}) (.+)", s)
        if m:
            flush(); lvl = len(m.group(1))
            attr = "" if lvl == 2 else ' {"level":3}'
            out.append(f"<!-- wp:heading{attr} -->\n<h{lvl} class=\"wp-block-heading\">{inline(m.group(2))}</h{lvl}>\n<!-- /wp:heading -->"); continue
        m = re.match(r"^(- |\d+\. )(.+)", s)
        if m:
            if para: flush()
            ol = not m.group(1).startswith("-"); lst.append(m.group(2)); continue
        if lst: flush()
        para.append(s)
    flush()
    return "\n\n".join(out)

def parse(path):
    raw = open(path, encoding="utf-8").read()
    _, fm, body = raw.split("---", 2)
    meta = {}
    for l in fm.strip().splitlines():
        k, v = l.split(":", 1); meta[k.strip()] = v.strip()
    return meta, body.strip()

# ---------- featured image (1200x630) ----------
BERRY, BLUSH, PLUM = "#C8356B", "#F9D3DF", "#3B1430"
def nail(x, y, s, rot, base, tip=None, heart=None, dots=None):
    g = f'<g transform="translate({x} {y}) rotate({rot}) scale({s}) translate(-128 -128)">'
    g += f'<clipPath id="c{x}{y}"><path d="{NAIL}"/></clipPath><path fill="{base}" d="{NAIL}"/>'
    if tip: g += f'<g clip-path="url(#c{x}{y})"><path fill="{tip}" d="M40 0 H216 V92 Q128 62 40 92 Z"/></g>'
    if heart: g += f'<path fill="{heart}" d="{HEART}"/>'
    if dots: g += "".join(f'<circle cx="{cx}" cy="{cy}" r="9" fill="{dots}"/>' for cx, cy in [(100,90),(150,120),(105,150),(155,180),(110,200)])
    g += '<path fill="#fff" opacity=".35" d="M86 120 C86 80 100 60 112 50 C100 80 98 130 100 190 C92 180 86 160 86 120Z"/></g>'
    return g
SETS = {
 "winter-nail-ideas": [("#7A1F3D",None,None,None),(BERRY,None,BLUSH,None),("#1F3B2D",None,None,None),("#E9DCD8","#FFFFFF",None,None),("#1F2A4A",None,None,"#D9DDF0")],
 "nail-shapes-guide": [("#D7A592",None,None,None),(BERRY,None,None,None),("#B59BDF",None,None,None),(BERRY,None,BLUSH,None),("#EBAFC0","#FFFFFF",None,None)],
 "short-nail-ideas": [("#EBAFC0","#FFFFFF",None,None),(BERRY,None,BLUSH,None),("#FFF7F2",None,None,"#1F1A2E"),("#B59BDF",None,None,None),("#D7A592",None,None,None)],
}
def featured(slug, kicker, l1, accent, l2):
    nails = "".join(nail(700 + i*104, 300 + abs(i-2)*22, 0.78 if i==2 else 0.68, (i-2)*8, *SETS[slug][i]) for i in range(5))
    return f'''<!doctype html><html><head><meta charset="utf-8"><link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;600&family=Playfair+Display:ital,wght@1,700&display=swap" rel="stylesheet">
<style>body{{margin:0;width:1200px;height:630px;overflow:hidden;background:{BLUSH};font-family:Poppins,sans-serif;color:{PLUM};position:relative}}
.k{{position:absolute;left:72px;top:96px;font-size:20px;letter-spacing:.16em;text-transform:uppercase;color:{BERRY};font-weight:600}}
h1{{position:absolute;left:72px;top:140px;width:520px;margin:0;font-size:64px;line-height:1.08;font-weight:600;letter-spacing:-1px}}
h1 em{{font-family:'Playfair Display',serif;font-style:italic;color:{BERRY};font-weight:700}}
.u{{position:absolute;left:72px;bottom:64px;font-size:22px;font-weight:600;color:{BERRY}}}</style></head><body>
<div class="k">{kicker}</div><h1>{l1} <em>{accent}</em> {l2}</h1><div class="u">nailpixa.com</div>
<svg width="1200" height="630" style="position:absolute;inset:0">{nails}</svg></body></html>'''

IMG = {
 "winter-nail-ideas": ("Nail ideas · 2026", "25 cozy", "winter", "nail ideas"),
 "nail-shapes-guide": ("Nail guide", "Find your", "perfect", "nail shape"),
 "short-nail-ideas": ("Nail ideas", "20 cute", "short", "nail designs"),
}
import os
os.makedirs("images", exist_ok=True); os.makedirs("posts/out", exist_ok=True)
summary = {}
for slug in IMG:
    meta, body = parse(f"posts/{slug}.md")
    open(f"posts/out/{slug}.html", "w", encoding="utf-8").write(to_blocks(body))
    open(f"images/{slug}.html", "w", encoding="utf-8").write(featured(slug, *IMG[slug]))
    summary[slug] = meta
json.dump(summary, open("posts/out/meta.json", "w"), indent=1)
print("done")
