"""Builds the Elementor clipboard JSON for the Nailpixa home page."""
import json, random

random.seed(42)
def eid(): return "%07x" % random.getrandbits(28)

BERRY, BLUSH, PLUM, SOFT = "#C8356B", "#F9D3DF", "#3B1430", "#FFF5F8"

def pad(t, r, b, l): return {"unit": "px", "top": str(t), "right": str(r), "bottom": str(b), "left": str(l), "isLinked": False}

def container(children, bg=None, width=1120, padding=(56, 20, 56, 20), direction="column", gap=24, boxed=True, extra=None):
    s = {"content_width": "boxed" if boxed else "full", "boxed_width": {"unit": "px", "size": width, "sizes": []},
         "flex_direction": direction, "flex_gap": {"unit": "px", "size": gap, "column": str(gap), "row": str(gap), "isLinked": True},
         "padding": pad(*padding), "padding_mobile": pad(36, 16, 36, 16)}
    if direction == "row":
        s["flex_direction_mobile"] = "column"; s["flex_wrap"] = "nowrap"
    if bg: s.update({"background_background": "classic", "background_color": bg})
    if extra: s.update(extra)
    return {"id": eid(), "elType": "container", "isInner": False, "settings": s, "elements": children}

def inner(children, extra=None):
    c = container(children, padding=(24, 22, 24, 22), gap=8)
    c["isInner"] = True
    c["settings"].update({"content_width": "full", "background_background": "classic", "background_color": "#FFFFFF",
                          "border_border": "solid", "border_width": {"unit": "px", "top": "1", "right": "1", "bottom": "1", "left": "1", "isLinked": True},
                          "border_color": "#F0C9D6", "border_radius": {"unit": "px", "top": "20", "right": "20", "bottom": "20", "left": "20", "isLinked": True},
                          "padding_mobile": pad(20, 18, 20, 18)})
    if extra: c["settings"].update(extra)
    return c

def heading(text, tag="h2", size=34, size_m=26, align="center", color=PLUM):
    return {"id": eid(), "elType": "widget", "widgetType": "heading", "isInner": False, "elements": [],
            "settings": {"title": text, "header_size": tag, "align": align, "title_color": color,
                         "typography_typography": "custom", "typography_font_family": "Poppins", "typography_font_weight": "600",
                         "typography_font_size": {"unit": "px", "size": size, "sizes": []},
                         "typography_font_size_mobile": {"unit": "px", "size": size_m, "sizes": []},
                         "typography_line_height": {"unit": "em", "size": 1.2, "sizes": []}}}

def text(html, align="center", size=17):
    return {"id": eid(), "elType": "widget", "widgetType": "text-editor", "isInner": False, "elements": [],
            "settings": {"editor": html, "align": align, "text_color": PLUM,
                         "typography_typography": "custom", "typography_font_family": "Poppins", "typography_font_weight": "400",
                         "typography_font_size": {"unit": "px", "size": size, "sizes": []},
                         "typography_line_height": {"unit": "em", "size": 1.65, "sizes": []}}}

def html_w(code): return {"id": eid(), "elType": "widget", "widgetType": "html", "isInner": False, "elements": [], "settings": {"html": code}}
def shortcode(sc): return {"id": eid(), "elType": "widget", "widgetType": "shortcode", "isInner": False, "elements": [], "settings": {"shortcode": sc}}

hero = container([
    html_w('<p class="np-kicker">Free · Private · No app needed</p>'),
    heading('Virtual Nail Try-On: See Nail Designs on <em class="np-accent">Your Own Hand</em>', "h1", 46, 30),
    text("<p>Upload or snap a photo of your hand or feet and try 16 nail designs, 5 nail shapes and 3 lengths in seconds. Your photo never leaves your phone.</p>", size=18),
    shortcode("[nailpixa_tryon]"),
], bg=SOFT, padding=(48, 20, 64, 20), gap=16)

steps = container([
    heading("How the nail try-on works", "h2"),
    container([
        inner([heading("1. Add your photo", "h3", 20, 19, "left", BERRY), text("<p>Upload a photo or use your camera. Show the back of your hand with fingers spread, or your toes from above.</p>", "left", 15)]),
        inner([heading("2. Pick a design", "h3", 20, 19, "left", BERRY), text("<p>Nails are found automatically. Switch between colours, French tips, chrome, glitter, shapes and lengths.</p>", "left", 15)]),
        inner([heading("3. Save and share", "h3", 20, 19, "left", BERRY), text("<p>Save your favourite look as an image to show your nail tech, pin it, or send it to friends.</p>", "left", 15)]),
    ], direction="row", padding=(8, 0, 0, 0), gap=20, boxed=False),
])

why = container([
    heading("Why try nails before you paint?", "h2"),
    text("<p>A colour that looks perfect on Pinterest can look completely different on your skin tone, nail length and finger shape. With a virtual nail try-on you can compare berry, nude, red, lilac or chrome side by side, test almond against square or coffin nails, and walk into the salon knowing exactly what you want. It's also a fun way to plan seasonal manicures, wedding nails or a matching pedicure without buying a single bottle of polish.</p>"),
], bg="#FFFFFF", width=860)

designs = container([
    heading("Nail designs you can try", "h2"),
    text("<p><strong>Colours:</strong> Berry Crush, Classic Red, Nude Latte, Milky Pink, Lilac Dream, Matcha and Midnight.<br>"
         "<strong>Nail art:</strong> French tip, berry French, baby boomer ombré, sunset ombré, glazed chrome, gold glitter, pixel hearts, polka dots and white marble.<br>"
         "<strong>Shapes:</strong> almond, oval, square, coffin and stiletto, in short, medium or long.</p>"
         "<p>Need ideas first? Browse our <a href=\"/winter-nail-ideas/\">winter nail ideas</a>, find your best shape in the <a href=\"/nail-shapes-guide/\">nail shapes guide</a>, or see <a href=\"/short-nail-ideas/\">short nail ideas</a>.</p>"),
], bg=SOFT, width=860)

blog_cards = """<div class="np-cards">
<a class="np-card" href="/winter-nail-ideas/"><img src="/wp-content/uploads/2026/12/winter-nail-ideas.webp" alt="Winter nail ideas" width="1200" height="630" loading="lazy"><span>Winter Nail Ideas 2026: 25 Cozy Designs</span></a>
<a class="np-card" href="/nail-shapes-guide/"><img src="/wp-content/uploads/2026/12/nail-shapes-guide.webp" alt="Nail shapes guide" width="1200" height="630" loading="lazy"><span>Nail Shapes Guide: Find Your Best Shape</span></a>
<a class="np-card" href="/short-nail-ideas/"><img src="/wp-content/uploads/2026/12/short-nail-ideas.webp" alt="Short nail ideas" width="1200" height="630" loading="lazy"><span>Short Nail Ideas: 20 Cute Designs</span></a>
</div>
<p class="np-more"><a href="/blog/">See all nail ideas →</a></p>"""
blog = container([heading("Fresh nail ideas from the blog", "h2"), html_w(blog_cards)])

FAQ = [
 ("Is the Nailpixa nail try-on free?", "Yes. The virtual nail try-on is completely free and works in your web browser. There's nothing to download and no sign-up."),
 ("Are my photos uploaded or saved?", "No. Your photo is processed on your own device and is never uploaded to our servers or stored. When you leave the page, it's gone."),
 ("Can I try pedicure designs on my feet?", "Yes. Choose Feet, add a photo of your toes from above, then tap each toenail to place a design. You can resize and turn each nail."),
 ("Why can't the tool find my nails?", "Use bright, even light and show the back of your hand with your fingers spread apart. If a nail is missed, just tap on it to add it yourself."),
 ("Does it work on my phone?", "Yes. It works on iPhone and Android phones, tablets and computers. On a phone you can take a photo with your camera right inside the tool."),
]
faq_html = '<div class="np-faq">' + "".join(f"<details><summary>{q}</summary><p>{a}</p></details>" for q, a in FAQ) + "</div>"
faq_ld = {"@context": "https://schema.org", "@type": "FAQPage", "mainEntity": [
    {"@type": "Question", "name": q, "acceptedAnswer": {"@type": "Answer", "text": a}} for q, a in FAQ]}
faq_html += '<script type="application/ld+json">' + json.dumps(faq_ld) + "</script>"
faq = container([heading("Frequently asked questions", "h2"), html_w(faq_html)], bg="#FFFFFF", width=860)

clip = {"type": "elementor", "siteurl": "https://nailpixa.com/wp-json/", "elements": [hero, steps, why, designs, blog, faq]}
open("home-elementor.json", "w", encoding="utf-8").write(json.dumps(clip))
print("ok", len(json.dumps(clip)))
