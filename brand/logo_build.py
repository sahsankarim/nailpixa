"""Builds the final Nailpixa logo files into ./final"""
import os

BERRY, BLUSH, PLUM = "#C8356B", "#F9D3DF", "#3B1430"
T = '<title>Nailpixa logo</title>'
NAIL = "M66 136 C66 66 100 30 128 30 C156 30 190 66 190 136 V194 A32 32 0 0 1 158 226 H98 A32 32 0 0 1 66 194 Z"


def heart_path(pat, u, x0, y0):
    d = ""
    for r, row in enumerate(pat):
        c = 0
        while c < len(row):
            if row[c] == "X":
                s = c
                while c < len(row) and row[c] == "X":
                    c += 1
                y = y0 + r * u
                d += f"M{x0+s*u:g} {y-0.5 if r else y:g}H{x0+c*u:g}V{y+u:g}H{x0+s*u:g}Z"
            else:
                c += 1
    return d


HEART = heart_path([".XX.XX.", "XXXXXXX", "XXXXXXX", ".XXXXX.", "..XXX..", "...X..."], 13, 128 - 3.5 * 13, 101)
HEART_S = heart_path(["XX.XX", "XXXXX", ".XXX.", "..X.."], 20, 128 - 2.5 * 20, 98)

# ---- custom monoline wordmark: x-height 100 (y100-200), stroke 24, round caps, pixel-square i dots ----
SW = 24


def g_n(x): return f"M{x+12} 112V188M{x+12} 188V150A38 38 0 0 1 {x+88} 150V188", []
def g_a(x):
    cx = x + 50
    return f"M{cx+38} 150A38 38 0 1 0 {cx+38} 150.01M{cx+38} 112V188", []
def g_i(x): return f"M{x+12} 112V188", [(x, 56)]
def g_l(x): return f"M{x+12} 36V188", []
def g_p(x):
    sx = x + 12
    cx = sx + 38
    return f"M{cx+38} 150A38 38 0 1 0 {cx+38} 150.01M{sx} 112V262", []
def g_x(x): return f"M{x+12} 112L{x+88} 188M{x+88} 112L{x+12} 188", []


LAYOUT = [(g_n, 0, "nail"), (g_a, 114, "nail"), (g_i, 232, "nail"), (g_l, 280, "nail"),
          (g_p, 328, "pixa"), (g_i, 444, "pixa"), (g_x, 482, "pixa"), (g_a, 594, "pixa")]
WM_W = 694
PARTS = {"nail": "", "pixa": ""}
DOTS = []
for fn, x, grp in LAYOUT:
    d, ds = fn(x)
    PARTS[grp] += d
    DOTS += ds


def wordmark_g(c1, c2, cdot):
    g = f'<g fill="none" stroke-width="{SW}" stroke-linecap="round" stroke-linejoin="round">'
    g += f'<path stroke="{c1}" d="{PARTS["nail"]}"/><path stroke="{c2}" d="{PARTS["pixa"]}"/></g>'
    g += "".join(f'<rect x="{x}" y="{y}" width="24" height="24" fill="{cdot}"/>' for x, y in DOTS)
    return g


def mark(nf, hf, heart=HEART):
    return f'<path fill="{nf}" d="{NAIL}"/><path fill="{hf}" d="{heart}"/>'


def svg(vb, body, bg=None):
    x, y, w, h = vb
    b = f'<rect x="{x}" y="{y}" width="{w}" height="{h}" fill="{bg}"/>' if bg else ""
    return f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="{x} {y} {w} {h}">{T}{b}{body}</svg>'


def horiz(nf, hf, c1, c2, cd, bg=None):
    s = 0.62
    ty = 128 - 150 * s
    body = mark(nf, hf) + f'<g transform="translate(236 {ty:.1f}) scale({s})">{wordmark_g(c1, c2, cd)}</g>'
    return svg((40, 4, 6 + 236 + WM_W * s + 26, 248), body, bg)


def stacked(nf, hf, c1, c2, cd, bg=None):
    s = 0.5
    ww = WM_W * s
    ms = 0.72
    body = (f'<g transform="translate({ww/2:.1f} 0) scale({ms}) translate(-128 0)">{mark(nf, hf)}</g>'
            f'<g transform="translate(0 {226*ms+12:.1f}) scale({s})">{wordmark_g(c1, c2, cd)}</g>')
    return svg((-24, 0, ww + 48, 226 * ms + 12 + 140 + 20), body, bg)


def profile(bg, nf, hf):
    return svg((0, 0, 256, 256), f'<g transform="translate(128 130) scale(0.66) translate(-128 -128)">{mark(nf, hf)}</g>', bg)


FILES = {
    "nailpixa-symbol.svg": svg((0, 0, 256, 256), mark(BERRY, BLUSH)),
    "nailpixa-symbol-small.svg": svg((0, 0, 256, 256), mark(BERRY, BLUSH, HEART_S)),
    "nailpixa-symbol-reversed.svg": svg((0, 0, 256, 256), mark(BLUSH, BERRY)),
    "nailpixa-symbol-onecolour.svg": svg((0, 0, 256, 256), f'<path fill="{BERRY}" fill-rule="evenodd" d="{NAIL} {HEART}"/>'),
    "nailpixa-symbol-onecolour-small.svg": svg((0, 0, 256, 256), f'<path fill="{BERRY}" fill-rule="evenodd" d="{NAIL} {HEART_S}"/>'),
    "nailpixa-wordmark.svg": svg((-4, 20, WM_W + 8, 260), wordmark_g(PLUM, BERRY, BERRY)),
    "nailpixa-wordmark-white.svg": svg((-4, 20, WM_W + 8, 260), wordmark_g("#FFFFFF", BLUSH, BLUSH)),
    "nailpixa-horizontal.svg": horiz(BERRY, BLUSH, PLUM, BERRY, BERRY),
    "nailpixa-horizontal-reversed.svg": horiz(BLUSH, BERRY, "#FFFFFF", BLUSH, BLUSH),
    "nailpixa-stacked.svg": stacked(BERRY, BLUSH, PLUM, BERRY, BERRY),
    "nailpixa-stacked-reversed.svg": stacked(BLUSH, BERRY, "#FFFFFF", BLUSH, BLUSH),
    "nailpixa-profile.svg": profile(BLUSH, BERRY, BLUSH),
    "nailpixa-profile-berry.svg": profile(BERRY, BLUSH, BERRY),
}

if __name__ == "__main__":
    os.makedirs("final", exist_ok=True)
    for k, v in FILES.items():
        open(os.path.join("final", k), "w").write(v)
    print(len(FILES), "files")
