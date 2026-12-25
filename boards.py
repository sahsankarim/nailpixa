"""Renders nail design boards (in-post images) and featured images with the try-on tool's nail art.

Board spec: list of nails, each "design|label" or "design|label|shape|skin".
design = an id from the tool's DESIGNS, an id from EXTRA below, or a factory call such as
"cat:#0E3B2C:#7FE0B0" (cat-eye base/glow), "fr:#F2D3C4:#C8356B" (French base/tip),
"sol:#B3122B" (solid colour), "chr:#c1:#c2:#c3" (chrome gradient).
"""
import json, os, pathlib, re, sys
from PIL import Image
ROOT = pathlib.Path(__file__).parent
sys.path.insert(0, str(ROOT))
from shot import shot

TOOL = (ROOT / "tool" / "nailpixa-tryon.html").read_text(encoding="utf-8")
HELPERS = TOOL[TOOL.index("  function lin(c,L,stops)"):TOOL.index("  var SHAPES=")]
SHAPE = TOOL[TOOL.index("  function shapePath("):TOOL.index("  /* ---------- state")]

EXTRA = r"""
  function stripes(c,w,L,bg,col,step,ang){base(c,w,L,bg);c.save();c.rotate(ang);c.fillStyle=col;for(var x=-w*3;x<w*3;x+=step*2)c.fillRect(x,-L*2,step,L*3);c.restore()}
  function heartAt(c,x,y,s,col){c.fillStyle=col;c.beginPath();c.moveTo(x,y+s*.35);c.bezierCurveTo(x-s*1.1,y-s*.35,x-s*.45,y-s*1.05,x,y-s*.45);c.bezierCurveTo(x+s*.45,y-s*1.05,x+s*1.1,y-s*.35,x,y+s*.35);c.fill()}
  function flake(c,x,y,r,col){c.strokeStyle=col;c.lineWidth=Math.max(1,r*.14);c.lineCap='round';for(var i=0;i<6;i++){var a=i*Math.PI/3,ex=x+Math.cos(a)*r,ey=y+Math.sin(a)*r;c.beginPath();c.moveTo(x,y);c.lineTo(ex,ey);c.stroke();var mx=x+Math.cos(a)*r*.6,my=y+Math.sin(a)*r*.6;c.beginPath();c.moveTo(mx,my);c.lineTo(mx+Math.cos(a+.7)*r*.28,my+Math.sin(a+.7)*r*.28);c.moveTo(mx,my);c.lineTo(mx+Math.cos(a-.7)*r*.28,my+Math.sin(a-.7)*r*.28);c.stroke()}}
  function tip(c,w,L,col,d,k){tipPath(c,w,L,d||.74,k||.6);c.fillStyle=col;c.fill()}
  var FACT={
    sol:function(a){return solid(a[0])},
    fr:function(a){return function(c,w,L){base(c,w,L,a[0]);tip(c,w,L,a[1],+(a[2]||.74),+(a[3]||.6))}},
    cat:function(a){return function(c,w,L){base(c,w,L,a[0]);var g=c.createLinearGradient(-w,-L*.15,w,-L*.95);g.addColorStop(0,'rgba(0,0,0,0)');g.addColorStop(.36,'rgba(0,0,0,0)');g.addColorStop(.5,a[1]);g.addColorStop(.64,'rgba(0,0,0,0)');g.addColorStop(1,'rgba(0,0,0,0)');c.globalAlpha=.95;c.fillStyle=g;c.fillRect(-w,-L*1.2,w*2,L*1.6);c.globalAlpha=1;sparkle(c,w,L,5,['rgba(255,255,255,.35)'],.03)}},
    chr:function(a){return function(c,w,L){var g=c.createLinearGradient(-w,0,w,-L*.6);a.forEach(function(col,i){g.addColorStop(i/(a.length-1),col)});c.fillStyle=g;c.fillRect(-w,-L*1.2,w*2,L*1.6);var h=c.createLinearGradient(-w,0,w,0);h.addColorStop(0,'rgba(255,255,255,0)');h.addColorStop(.42,'rgba(255,255,255,.75)');h.addColorStop(.5,'rgba(255,255,255,0)');c.fillStyle=h;c.fillRect(-w,-L*1.2,w*2,L*1.6)}},
    gl:function(a){return function(c,w,L){base(c,w,L,a[0]);sparkle(c,w,L,+(a[3]||3),[a[1],a[2]||'#FFFFFF'],.07)}},
    jelly:function(a){return function(c,w,L){c.globalAlpha=.62;base(c,w,L,a[0]);c.globalAlpha=1;var g=c.createLinearGradient(0,0,0,-L);g.addColorStop(0,'rgba(255,255,255,.18)');g.addColorStop(1,'rgba(255,255,255,0)');c.fillStyle=g;c.fillRect(-w,-L*1.2,w*2,L*1.6)}},
    matte:function(a){return function(c,w,L){base(c,w,L,a[0]);c.__matte=1}}
  };
  var EXTRA={
    candycane:function(c,w,L){stripes(c,w,L,'#FFFFFF','#C8102E',w*.28,-.6)},
    snowflake:function(c,w,L){base(c,w,L,'#1F2A4A');flake(c,0,-L*.52,w*.42,'#FFFFFF');flake(c,-w*.5,-L*.95,w*.16,'rgba(255,255,255,.8)')},
    holly:function(c,w,L){base(c,w,L,'#F6EDEA');c.fillStyle='#2F6B3A';[-1,1].forEach(function(k){c.beginPath();c.ellipse(k*w*.26,-L*.5,w*.28,w*.12,k*.5,0,7);c.fill()});[[-.1,-.42],[.1,-.42],[0,-.58]].forEach(function(p){c.fillStyle='#C8102E';c.beginPath();c.arc(p[0]*w*2,p[1]*L,w*.12,0,7);c.fill()})},
    xmastree:function(c,w,L){base(c,w,L,'#1E5A3A');var r=rnd(4);['#F2CF6B','#FFFFFF','#E8475F'].forEach(function(col){for(var i=0;i<4;i++){c.fillStyle=col;c.beginPath();c.arc((r()*1.6-.8)*w,-(r()*.85+.12)*L,w*.08,0,7);c.fill()}})},
    redbow:function(c,w,L){base(c,w,L,'#F7EDEC');var y=-L*.56,s=w*.4;c.fillStyle='#C8102E';[-1,1].forEach(function(k){c.beginPath();c.moveTo(0,y);c.bezierCurveTo(k*s*1.3,y-s,k*s*1.6,y+s*.6,0,y);c.fill();c.beginPath();c.moveTo(0,y);c.quadraticCurveTo(k*s*.5,y+s*1.1,k*s*.75,y+s*1.6);c.lineTo(k*s*.35,y+s*1.5);c.quadraticCurveTo(k*s*.2,y+s*.9,0,y);c.fill()});c.beginPath();c.arc(0,y,s*.22,0,7);c.fill()},
    champagne:function(c,w,L){base(c,w,L,'#D9B56A');sparkle(c,w,L,21,['#FFF2C4','#B88A3A','#FFFFFF','#E9CB86'],.09)},
    disco:function(c,w,L){base(c,w,L,'#B9BEC8');var q=w*.34,r=rnd(8);for(var y=0;y>-L*1.25;y-=q)for(var x=-w;x<w;x+=q){var v=Math.floor(150+r()*105);c.fillStyle='rgb('+v+','+v+','+(v+8>255?255:v+8)+')';c.fillRect(x+.6,y-q+.6,q-1.2,q-1.2)}},
    blackgold:function(c,w,L){base(c,w,L,'#141018');tipPath(c,w,L,.74,.6);var g=c.createLinearGradient(-w,0,w,0);g.addColorStop(0,'#B88A3A');g.addColorStop(.45,'#FFF0B8');g.addColorStop(1,'#C9993F');c.fillStyle=g;c.fill()},
    tinyhearts:function(c,w,L){base(c,w,L,'#F8DCE4');heartAt(c,0,-L*.55,w*.26,'#C8102E');heartAt(c,-w*.45,-L*.9,w*.13,'#C8356B')},
    hearttip:function(c,w,L){base(c,w,L,'#F3D7CF');tip(c,w,L,'#C8102E',.76,.62);heartAt(c,w*.1,-L*.4,w*.16,'#C8102E')},
    redfrench:function(c,w,L){base(c,w,L,'#F1D3CA');tip(c,w,L,'#C8102E',.74,.6)},
    micro:function(c,w,L){base(c,w,L,'#F2D3C8');tip(c,w,L,'#FFFDFB',.9,.84)},
    vfrench:function(c,w,L){base(c,w,L,'#F2D3C8');c.beginPath();c.moveTo(-w,-L*.95);c.lineTo(0,-L*.62);c.lineTo(w,-L*.95);c.lineTo(w,-L*1.3);c.lineTo(-w,-L*1.3);c.closePath();c.fillStyle='#FFFDFB';c.fill()},
    doublefrench:function(c,w,L){base(c,w,L,'#F2D3C8');tip(c,w,L,'#FFFDFB',.82,.7);c.strokeStyle='#C8356B';c.lineWidth=Math.max(1,w*.07);c.beginPath();c.moveTo(-w,-L*.64);c.quadraticCurveTo(0,-L*.5,w,-L*.64);c.stroke()},
    rainbowfrench:function(c,w,L){base(c,w,L,'#F4DCD3');var cols=['#B59BDF','#9ED9C2','#F2DB8C','#F6A9C0'];cols.forEach(function(col,i){c.save();tipPath(c,w,L,.74-.0*i,.6);c.clip();c.fillStyle=col;c.fillRect(-w+i*w*.5,-L*1.3,w*.5+1,L*.8);c.restore()})},
    mint:solid('#A8DCC8'),
    coral:solid('#F2705E'),
    white:solid('#FAF8F6'),
    sheerpink:function(c,w,L){c.fillStyle='rgba(246,196,206,.7)';c.fillRect(-w,-L*1.2,w*2,L*1.6)},
    bare:function(c,w,L){c.fillStyle='rgba(250,226,226,.45)';c.fillRect(-w,-L*1.2,w*2,L*1.6);tip(c,w,L,'rgba(255,255,255,.85)',.9,.84)},
    pearl:function(c,w,L){c.fillStyle=lin(c,L,[[0,'#FFFFFF'],[.55,'#F6DCE4'],[1,'#E6D6F0']]);c.fillRect(-w,-L*1.2,w*2,L*1.6);var g=c.createLinearGradient(-w,0,w,0);g.addColorStop(.3,'rgba(255,255,255,0)');g.addColorStop(.45,'rgba(255,255,255,.9)');g.addColorStop(.6,'rgba(255,255,255,0)');c.fillStyle=g;c.fillRect(-w,-L*1.2,w*2,L*1.6)},
    halfmoon:function(c,w,L){base(c,w,L,'#3B1430');c.fillStyle='#F3D7CF';c.beginPath();c.ellipse(0,0,w*.62,L*.24,0,Math.PI,0);c.fill()},
    goldline:function(c,w,L){base(c,w,L,'#F4E3DE');c.strokeStyle='#C9993F';c.lineWidth=Math.max(1,w*.08);c.beginPath();c.moveTo(0,L*.1);c.lineTo(0,-L*1.2);c.stroke()},
    dotdaisy:function(c,w,L){base(c,w,L,'#A9C9E8');var cx=0,cy=-L*.52;c.fillStyle='#FFFFFF';for(var i=0;i<5;i++){var a=i*Math.PI*2/5-Math.PI/2;c.beginPath();c.arc(cx+Math.cos(a)*w*.22,cy+Math.sin(a)*w*.22,w*.13,0,7);c.fill()}c.fillStyle='#F2C230';c.beginPath();c.arc(cx,cy,w*.11,0,7);c.fill()},
    tapestripes:function(c,w,L){base(c,w,L,'#FFF6F8');c.fillStyle='#C8356B';c.fillRect(-w,-L*.55,w*2,w*.16);c.fillStyle='#3B1430';c.fillRect(-w,-L*.7,w*2,w*.08)},
    lacedots:function(c,w,L){base(c,w,L,'#F6E9EC');c.fillStyle='#FFFFFF';for(var i=0;i<9;i++){var a=i/8*Math.PI;c.beginPath();c.arc(Math.cos(a)*w*.7,-L*.9+Math.sin(a)*-L*.0+(-Math.sin(a))*w*.25,w*.07,0,7);c.fill()}for(var j=0;j<4;j++){c.beginPath();c.arc(0,-L*.25-j*L*.15,w*.05,0,7);c.fill()}},
    sparkletip:function(c,w,L){base(c,w,L,'#F6E3E6');c.save();tipPath(c,w,L,.8,.66);c.clip();sparkle(c,w,L,31,['#FFFFFF','#E9D7FF','#FFE9F1'],.09);c.restore()},
    accentglitter:function(c,w,L){base(c,w,L,'#E9C3B6');sparkle(c,w,L,12,['#F3D27A','#FFFFFF','#E8B4C6'],.08)},
    mattetaupe:function(c,w,L){base(c,w,L,'#8E7A72');c.__matte=1},
    burgundy:solid('#5E1224'),
    forest:solid('#1E4A35'),
    navy:solid('#1B2547'),
    espresso:solid('#3A2420'),
    cobalt:solid('#2443A6'),
    orangered:solid('#E2412E'),
    fuchsia:solid('#D6247C'),
    peach:solid('#F7B79A'),
    softpink:solid('#F2BFCB'),
    sagegreen:solid('#A7B99A'),
    terracotta:solid('#B5573B'),
    plum:solid('#5B2349'),
    lavender:solid('#C9B6E8'),
    babyblue:solid('#B9D6F2'),
    tangerine:solid('#F5893B')
  };
"""

PAGE = r"""<!doctype html><html><head><meta charset="utf-8">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;600&family=Playfair+Display:ital,wght@1,700&display=swap" rel="stylesheet">
<style>
html,body{margin:0}body{width:__W__px;height:__H__px;overflow:hidden;background:#FFF5F8;font-family:Poppins,sans-serif;color:#3B1430}
.board{position:absolute;inset:0;background:#FBE4EC;display:flex;flex-direction:column;justify-content:center;padding:0 40px;box-sizing:border-box}
.row{display:flex;flex-wrap:wrap;gap:26px;justify-content:center}
.card{flex:0 0 330px;background:#FFF9FB;border-radius:26px;padding:16px 10px 18px;text-align:center;box-shadow:0 10px 26px -18px rgba(59,20,48,.45)}
.card canvas{width:100%;display:block}
.card b{display:block;font-size:30px;line-height:1.25;font-weight:600;margin-top:10px}
.feat{position:absolute;inset:0;background:#F9D3DF}
.feat .k{position:absolute;left:72px;top:96px;font-size:20px;letter-spacing:.16em;text-transform:uppercase;color:#C8356B;font-weight:600}
.feat h1{position:absolute;left:72px;top:140px;width:540px;margin:0;font-size:62px;line-height:1.08;font-weight:600;letter-spacing:-1px}
.feat h1 em{font-family:'Playfair Display',serif;font-style:italic;color:#C8356B;font-weight:700}
.feat .u{position:absolute;left:72px;bottom:60px;font-size:22px;font-weight:600;color:#C8356B}
.feat canvas{position:absolute;right:10px;top:0;width:580px;height:630px}
</style></head><body>__BODY__
<script>
(function(){
__HELPERS__
__EXTRA__
__SHAPE__
var BY={};DESIGNS.forEach(function(d){BY[d.id]=d.draw});
function get(id){if(BY[id])return BY[id];if(EXTRA[id])return EXTRA[id];var p=id.split(':');if(FACT[p[0]])return FACT[p[0]](p.slice(1));throw new Error('no design '+id)}
var SKIN={fair:['#F6D9C8','#E9BFA8'],light:['#EFC9AE','#DDAA8C'],medium:['#D9A47E','#C08660'],tan:['#B97E57','#9C6543'],deep:['#8A5A3C','#6E4329'],rich:['#5E3A26','#472A1A']};
function finger(c,cx,base,fw,fl,skin,toe){
  var s=SKIN[skin]||SKIN.light,g=c.createLinearGradient(cx-fw,0,cx+fw,0);g.addColorStop(0,s[1]);g.addColorStop(.35,s[0]);g.addColorStop(.7,s[0]);g.addColorStop(1,s[1]);
  c.fillStyle=g;c.beginPath();var top=base-fl,r=fw;c.moveTo(cx-fw,base+40);c.lineTo(cx-fw,top+r);c.arc(cx,top+r,fw,Math.PI,0);c.lineTo(cx+fw,base+40);c.closePath();c.fill();
  if(!toe){c.strokeStyle='rgba(0,0,0,.08)';c.lineWidth=2;c.beginPath();c.moveTo(cx-fw*.5,base-fl*.28);c.quadraticCurveTo(cx,base-fl*.24,cx+fw*.5,base-fl*.28);c.stroke()}
}
function nail(c,x,y,w,L,shape,id){
  c.save();c.translate(x,y);shapePath(c,shape,w,L);c.save();c.clip();var bed=c.createLinearGradient(0,0,0,-L);bed.addColorStop(0,'#EBB3B0');bed.addColorStop(.75,'#F4CFCB');bed.addColorStop(.76,'#FBF1EC');bed.addColorStop(1,'#FFF8F4');c.fillStyle=bed;c.fillRect(-w,-L*1.2,w*2,L*1.6);get(id)(c,w,L);
  var matte=c.__matte;c.__matte=0;
  if(!matte){var h=c.createLinearGradient(-w/2,0,w/2,0);h.addColorStop(0,'rgba(255,255,255,0)');h.addColorStop(.22,'rgba(255,255,255,.42)');h.addColorStop(.34,'rgba(255,255,255,0)');c.fillStyle=h;c.fillRect(-w,-L*1.2,w*2,L*1.6)}
  c.restore();shapePath(c,shape,w,L);c.strokeStyle='rgba(59,20,48,.12)';c.lineWidth=1.5;c.stroke();c.restore();
}
/* one nail on a finger, drawn in a canvas */
function card(cv,spec){
  var c=cv.getContext('2d'),W=cv.width,H=cv.height,toe=spec.toe,fw=toe?W*.30:W*.21,fl=toe?H*.62:H*.72,base=H*.98;
  finger(c,W/2,base,fw,fl,spec.skin,toe);
  var len={short:1,medium:1.3,long:1.65}[spec.len||'medium']||1.3,nw=fw*(toe?1.6:1.66),nl=nw*(toe?.8:.95)*len;
  var ny=base-fl+(toe?fw*.45+nl*.85:nl*.66);
  nail(c,W/2,ny,nw,nl,spec.shape||'almond',spec.d);
}
document.querySelectorAll('canvas[data-spec]').forEach(function(cv){card(cv,JSON.parse(cv.dataset.spec))});
/* featured: fan of five fingers */
var f=document.querySelector('canvas[data-fan]');
if(f){var c=f.getContext('2d'),L=JSON.parse(f.dataset.fan),n=L.length;
  L.forEach(function(sp,i){var a=(i-(n-1)/2)*.2;c.save();c.translate(f.width/2,f.height*1.25);c.rotate(a);
    var W=300,H=1250,t=document.createElement('canvas');t.width=W;t.height=H;card(t,Object.assign({len:'long'},sp));
    c.drawImage(t,-W/2,-H+Math.abs(i-(n-1)/2)*70);c.restore()});
}
document.body.dataset.done=1;
})();
</script></body></html>"""

def parse_item(s):
    p = s.split("|")
    d = {"d": p[0], "label": p[1] if len(p) > 1 else ""}
    if len(p) > 2 and p[2]: d["shape"] = p[2]
    if len(p) > 3 and p[3]: d["skin"] = p[3]
    if len(p) > 4 and p[4]: d["len"] = p[4]
    return d

def page(body, w, h):
    return (PAGE.replace("__W__", str(w)).replace("__H__", str(h)).replace("__BODY__", body)
            .replace("__HELPERS__", HELPERS).replace("__EXTRA__", EXTRA).replace("__SHAPE__", SHAPE))

def esc(s): return s.replace("&", "&amp;").replace("<", "&lt;").replace('"', "&quot;")

def board(items, out, toe=False, defaults=None):
    items = [dict(defaults or {}, **parse_item(i)) for i in items]
    n = len(items)
    rows = (n + 2) // 3
    ch = (560 if toe else 720) * 310 / 440 + 16 + 18 + 46
    W = 1200; H = int(rows * ch + (rows - 1) * 26 + 150)
    cards = "".join(
        f'<div class="card"><canvas width="440" height="{560 if toe else 720}" data-spec="{esc(json.dumps(dict(it, toe=toe)))}"></canvas><b>{esc(it["label"])}</b></div>'
        for it in items)
    html = page(f'<div class="board"><div class="row">{cards}</div></div>', W, H)
    return render(html, out, W, H)

def featured(fan, kicker, l1, acc, l2, out, toe=False):
    items = [dict(parse_item(i), toe=toe) for i in fan]
    body = (f'<div class="feat"><div class="k">{esc(kicker)}</div><h1>{esc(l1)} <em>{esc(acc)}</em> {esc(l2)}</h1>'
            f'<div class="u">nailpixa.com</div><canvas width="1160" height="1260" data-fan="{esc(json.dumps(items))}"></canvas></div>')
    return render(page(body, 1200, 630), out, 1200, 630)

def render(html, out, w, h):
    tmp = ROOT / "images" / "_tmp.html"
    tmp.write_text(html, encoding="utf-8")
    png = str(out) + ".png"
    shot(str(tmp), png, w, h)
    im = Image.open(png).convert("RGB")
    im.save(out, "WEBP", quality=86, method=6)
    os.remove(png)
    return out

if __name__ == "__main__":
    os.makedirs(ROOT / "images" / "boards", exist_ok=True)
    board(["sol:#C8102E|Glossy red", "candycane|Candy cane", "champagne|Gold glitter", "cat:#0E3B2C:#7FE0B0|Emerald cat-eye", "snowflake|Snowflake"],
          ROOT / "images" / "boards" / "_test.webp")
    featured(["sol:#C8102E|", "candycane|", "champagne|", "cat:#0E3B2C:#7FE0B0|", "snowflake|"], "Nail ideas", "30 festive", "Christmas", "nail ideas", ROOT / "images" / "boards" / "_feat.webp")
    print("ok")
