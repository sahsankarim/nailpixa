"""Builds the 15 new posts: block HTML with image placeholders, board + featured images, and publish.json."""
import json, os, pathlib, re, sys, html
ROOT = pathlib.Path(__file__).parent
sys.path.insert(0, str(ROOT))
import boards

SLUGS = ["christmas-nail-ideas", "new-years-eve-nails", "valentines-day-nails", "spring-nail-ideas", "almond-nail-ideas",
         "french-tip-nail-ideas", "chrome-nails", "cat-eye-nails", "pedicure-ideas", "nail-colors-for-skin-tone",
         "wedding-nails", "easy-nail-art-for-beginners", "make-nail-polish-last", "gel-vs-acrylic-vs-dip-powder",
         "how-to-grow-strong-nails"]

def inline(t):
    t = html.escape(t, quote=False)
    t = re.sub(r"\*\*(.+?)\*\*", r"<strong>\1</strong>", t)
    t = re.sub(r"\[(.+?)\]\((.+?)\)", r'<a href="\2">\1</a>', t)
    return t

def img_block(key, alt):
    a = html.escape(alt, quote=True)
    return (f'<!-- wp:image {{"id":__ID_{key}__,"sizeSlug":"full","linkDestination":"none"}} -->\n'
            f'<figure class="wp-block-image size-full"><img src="__URL_{key}__" alt="{a}" class="wp-image-__ID_{key}__"/></figure>\n<!-- /wp:image -->')

def to_blocks(body, slug, images):
    out, para, lst, ol = [], [], [], False
    def flush():
        nonlocal para, lst
        if para:
            out.append(f"<!-- wp:paragraph -->\n<p>{inline(' '.join(para))}</p>\n<!-- /wp:paragraph -->"); para = []
        if lst:
            tag = "ol" if ol else "ul"; attrs = ' {"ordered":true}' if ol else ""
            items = "".join(f"<!-- wp:list-item -->\n<li>{inline(i)}</li>\n<!-- /wp:list-item -->\n" for i in lst)
            out.append(f"<!-- wp:list{attrs} -->\n<{tag} class=\"wp-block-list\">{items}</{tag}>\n<!-- /wp:list -->"); lst = []
    n = 0
    for line in body.splitlines():
        s = line.strip()
        if s.startswith("@board "):
            flush(); n += 1
            spec = json.loads(s[7:]); key = f"{slug}-{n}"
            images.append({"key": key, "file": f"{key}-m.webp", "alt": spec["alt"], "spec": spec})
            out.append(img_block(key, spec["alt"])); continue
        if not s: flush(); continue
        m = re.match(r"^(#{2,3}) (.+)", s)
        if m:
            flush(); lvl = len(m.group(1))
            attr = "" if lvl == 2 else ' {"level":3}'
            out.append(f"<!-- wp:heading{attr} -->\n<h{lvl} class=\"wp-block-heading\">{inline(m.group(2))}</h{lvl}>\n<!-- /wp:heading -->"); continue
        m = re.match(r"^(- |\d+\. )(.+)", s)
        if m:
            if para: flush()
            new_ol = not m.group(1).startswith("-")
            if lst and new_ol != ol: flush()
            ol = new_ol; lst.append(m.group(2)); continue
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

if __name__ == "__main__":
    only = sys.argv[1:] or SLUGS
    outdir = ROOT / "posts" / "out2"; imgdir = ROOT / "images" / "posts2"
    outdir.mkdir(exist_ok=True); imgdir.mkdir(exist_ok=True)
    pub = json.load(open(outdir / "publish.json", encoding="utf-8")) if (outdir / "publish.json").exists() else {}
    for slug in SLUGS:
        meta, body = parse(ROOT / "posts" / f"{slug}.md")
        images = []
        content = to_blocks(body, slug, images)
        if slug in only:
            for im in images:
                boards.board(im["spec"]["items"], imgdir / im["file"], toe=im["spec"].get("toe", False))
            t = meta["feature_text"].split("|")
            if not os.environ.get('NOCOVER'): boards.featured(meta["feature_fan"].split(";"), meta["feature_kicker"], t[0], t[1], t[2],
                            imgdir / f"{slug}-cover.webp", toe=bool(meta.get("feature_toe")))
            print("rendered", slug)
        words = len(re.sub(r"<[^>]+>", " ", content).split())
        pub[slug] = {"title": meta["title"], "slug": slug, "content": content, "category": meta["category"],
                     "tags": [x.strip() for x in meta["tags"].split(",")], "seo_title": meta["seo_title"],
                     "meta": meta["meta"], "keyphrase": meta["keyphrase"], "words": words,
                     "cover": {"file": f"{slug}-cover.webp", "alt": meta["title"]},
                     "images": [{"key": i["key"], "file": i["file"], "alt": i["alt"]} for i in images]}
    json.dump(pub, open(outdir / "publish.json", "w", encoding="utf-8"), ensure_ascii=False)
    for k, v in pub.items(): print(k, v["words"], "words,", len(v["images"]), "boards")
