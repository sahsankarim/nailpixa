/**
 * Nailpixa nail try-on tool. Use the shortcode [nailpixa_tryon] on any page.
 */
add_shortcode( 'nailpixa_tryon', function () {
	ob_start();
	?>
<div id="npx" class="npx" data-part="hand">
<style>
#npx{--berry:#C8356B;--blush:#F9D3DF;--plum:#3B1430;--soft:#FFF5F8;--line:#F0C9D6;font-family:Poppins,system-ui,sans-serif;color:var(--plum);max-width:1080px;margin:0 auto}
#npx *{box-sizing:border-box}
#npx [hidden]{display:none!important}
#npx .npx-card{background:#fff;border:1px solid var(--line);border-radius:24px;padding:clamp(16px,3vw,32px);box-shadow:0 12px 40px -18px rgba(200,53,107,.35)}
#npx .npx-seg{display:inline-flex;background:var(--soft);border:1px solid var(--line);border-radius:999px;padding:4px;gap:4px}
#npx .npx-seg button{border:0;background:transparent;color:var(--plum);font:600 15px/1 Poppins,system-ui,sans-serif;padding:11px 20px;border-radius:999px;cursor:pointer}
#npx .npx-seg button[aria-pressed=true]{background:var(--berry);color:#fff}
#npx .npx-start{text-align:center}
#npx .npx-drop{margin-top:20px;border:2px dashed var(--line);border-radius:20px;padding:clamp(24px,5vw,48px) 16px;background:var(--soft);transition:border-color .2s,background .2s}
#npx .npx-drop.is-over{border-color:var(--berry);background:#fff}
#npx .npx-drop h3{font:600 clamp(20px,3vw,26px)/1.25 Poppins,system-ui,sans-serif;margin:0 0 8px;color:var(--plum)}
#npx .npx-drop p{margin:0 0 20px;font-size:15px;opacity:.8}
#npx .npx-actions{display:flex;flex-wrap:wrap;gap:12px;justify-content:center}
#npx .npx-btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:48px;padding:0 24px;border-radius:999px;border:2px solid var(--berry);background:#fff;color:var(--berry);font:600 15px/1 Poppins,system-ui,sans-serif;cursor:pointer;text-decoration:none;transition:transform .15s,background .15s,color .15s}
#npx .npx-btn:hover{transform:translateY(-1px)}
#npx .npx-btn.primary{background:var(--berry);color:#fff}
#npx .npx-btn.small{min-height:38px;padding:0 14px;font-size:13px;border-width:1.5px}
#npx .npx-btn:focus-visible,#npx .npx-seg button:focus-visible,#npx .npx-sw:focus-visible,#npx .npx-chip:focus-visible{outline:3px solid var(--plum);outline-offset:2px}
#npx .npx-ico{flex:none;width:20px;height:20px;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round;pointer-events:none}
#npx .npx-privacy .npx-ico{width:15px;height:15px;margin-right:6px;vertical-align:-2px}
#npx .npx-privacy{margin:16px 0 0;font-size:13px;opacity:.75}
#npx .npx-tips{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-top:20px;text-align:left}
#npx .npx-tips div{background:#fff;border:1px solid var(--line);border-radius:14px;padding:12px 14px;font-size:13px;line-height:1.45}
#npx .npx-tips b{display:block;color:var(--berry);font-size:14px;margin-bottom:2px}
#npx .npx-cam{position:relative;border-radius:20px;overflow:hidden;background:#000;margin-top:16px}
#npx .npx-cam video{display:block;width:100%;max-height:70vh;object-fit:contain}
#npx .npx-cam .npx-actions{position:absolute;left:0;right:0;bottom:16px}
#npx .npx-editor{display:grid;grid-template-columns:minmax(0,1.35fr) minmax(280px,1fr);gap:24px;align-items:start}
#npx .npx-stage{position:relative;border-radius:18px;overflow:hidden;background:var(--soft);touch-action:none}
#npx .npx-stage canvas{display:block;width:100%;height:auto;cursor:crosshair}
#npx .npx-status{position:absolute;left:12px;right:12px;top:12px;background:rgba(59,20,48,.88);color:#fff;border-radius:12px;padding:10px 14px;font-size:13px;line-height:1.4;pointer-events:none}
#npx .npx-panel h4{font:600 13px/1 Poppins,system-ui,sans-serif;letter-spacing:.08em;text-transform:uppercase;margin:18px 0 10px;color:var(--berry)}
#npx .npx-panel h4:first-child{margin-top:0}
#npx .npx-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:10px}
#npx .npx-sw{border:2px solid transparent;background:var(--soft);border-radius:14px;padding:6px 4px 8px;cursor:pointer;display:flex;flex-direction:column;align-items:center;gap:4px;font:500 11px/1.2 Poppins,system-ui,sans-serif;color:var(--plum)}
#npx .npx-sw canvas{width:34px;height:50px}
#npx .npx-sw[aria-pressed=true]{border-color:var(--berry);background:#fff}
#npx .npx-chips{display:flex;flex-wrap:wrap;gap:8px}
#npx .npx-chip{border:1.5px solid var(--line);background:#fff;border-radius:999px;padding:8px 14px;font:500 13px/1 Poppins,system-ui,sans-serif;color:var(--plum);cursor:pointer}
#npx .npx-chip[aria-pressed=true]{border-color:var(--berry);background:var(--berry);color:#fff}
#npx .npx-range{display:flex;align-items:center;gap:10px;font-size:13px}
#npx .npx-range input{flex:1;accent-color:var(--berry)}
#npx .npx-row{display:flex;flex-wrap:wrap;gap:8px;margin-top:18px}
#npx .npx-hint{font-size:12.5px;line-height:1.5;opacity:.75;margin:10px 0 0}
#npx .npx-left,#npx .npx-panel{min-width:0}
#npx .npx-stage{display:flex;justify-content:center;align-items:center}
#npx .npx-stage canvas.npx-loupe{position:absolute;left:0;top:0;width:132px;height:132px;border-radius:50%;border:3px solid #fff;box-shadow:0 12px 30px -8px rgba(59,20,48,.6);pointer-events:none;display:none;background:#fff;z-index:3}
#npx .npx-stage canvas.npx-loupe.on{display:block}
#npx .npx-bar{margin-top:12px;display:flex;flex-direction:column;gap:10px}
#npx .npx-quick{display:flex;gap:8px;flex-wrap:wrap}
#npx .npx-qb{display:inline-flex;align-items:center;gap:6px;min-height:44px;padding:0 16px;border-radius:999px;border:1.5px solid var(--line);background:#fff;color:var(--plum);font:600 14px/1 Poppins,system-ui,sans-serif;cursor:pointer;touch-action:manipulation;transition:background .15s,border-color .15s,color .15s,transform .12s}
#npx .npx-qb:active{transform:scale(.96)}
#npx .npx-qb[aria-pressed=true]{background:var(--plum);border-color:var(--plum);color:#fff}
#npx .npx-qb[disabled]{opacity:.45;cursor:default}
#npx .npx-qb svg,#npx .npx-tb svg{width:20px;height:20px;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;flex:none}
#npx .npx-tools{display:grid;grid-template-columns:repeat(4,1fr);gap:8px;background:var(--soft);border:1px solid var(--line);border-radius:18px;padding:10px}
#npx .npx-tools-h{grid-column:1/-1;font-size:12.5px;line-height:1.4;margin:0 2px 2px;color:#6E4A63}
#npx .npx-tb{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:5px;min-height:60px;border:1px solid var(--line);border-radius:14px;background:#fff;color:var(--plum);font:500 12px/1.1 Poppins,system-ui,sans-serif;cursor:pointer;touch-action:manipulation;user-select:none;-webkit-user-select:none;-webkit-touch-callout:none;transition:transform .12s,background-color .12s}
#npx .npx-tb:active,#npx .npx-tb.is-held{transform:scale(.94);background:var(--blush)}
#npx .npx-tb.del{color:#B3261E}
#npx .npx-tb.done{background:var(--berry);border-color:var(--berry);color:#fff}
#npx .npx-filter{margin-bottom:12px}
#npx .npx-filter .npx-chip{padding:7px 12px;font-size:12.5px}
#npx .npx-sw.is-new::after{content:"New";position:absolute;top:4px;right:4px;background:var(--berry);color:#fff;font:600 9px/1 Poppins,system-ui,sans-serif;padding:3px 5px;border-radius:6px}
#npx .npx-sw{position:relative}
@media (max-width:820px){
 #npx .npx-editor{grid-template-columns:minmax(0,1fr);gap:18px}
 #npx .npx-tips{grid-template-columns:1fr}
 #npx .npx-stage canvas{width:auto;max-width:100%;max-height:62vh}
 #npx .npx-grid{display:flex;overflow-x:auto;gap:8px;padding:2px 2px 10px;scroll-snap-type:x proximity;-webkit-overflow-scrolling:touch}
 #npx .npx-sw{flex:0 0 76px;scroll-snap-align:start}
 #npx .npx-chip{min-height:40px}
 #npx .npx-quick{flex-wrap:nowrap;gap:6px}
 #npx .npx-qb{flex:1 1 auto;justify-content:center;padding:0 10px;font-size:13px;gap:5px;white-space:nowrap}
 #npx .npx-qb svg{width:18px;height:18px}
 #npx .npx-tb{font-size:11.5px;padding:0 2px}
 #npx .npx-filter{flex-wrap:nowrap;overflow-x:auto;padding-bottom:4px}
 #npx .npx-grid,#npx .npx-filter{scrollbar-width:none}
 #npx .npx-grid::-webkit-scrollbar,#npx .npx-filter::-webkit-scrollbar{display:none}
 #npx .npx-filter .npx-chip{flex:none}
}
@media (prefers-reduced-motion:reduce){#npx .npx-btn{transition:none}}
</style>

<div class="npx-card">
  <section class="npx-start" data-view="start">
    <div class="npx-seg" role="group" aria-label="Hands or feet">
      <button type="button" data-part="hand" aria-pressed="true">Hands</button>
      <button type="button" data-part="foot" aria-pressed="false">Feet</button>
    </div>
    <div class="npx-drop">
      <h3 data-copy="title">Try nail designs on your own hand</h3>
      <p data-copy="sub">Upload or take a photo of the back of your hand, fingers spread.</p>
      <div class="npx-actions">
        <label class="npx-btn primary"><svg class="npx-ico" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 16V4M7 9l5-5 5 5M4 16v3a1.5 1.5 0 0 0 1.5 1.5h13A1.5 1.5 0 0 0 20 19v-3"/></svg>Upload photo<input type="file" accept="image/*" data-act="file" hidden></label>
        <button type="button" class="npx-btn" data-act="camera"><svg class="npx-ico" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7.5h3.2L9 5h6l1.8 2.5H20a1.5 1.5 0 0 1 1.5 1.5v9A1.5 1.5 0 0 1 20 19.5H4A1.5 1.5 0 0 1 2.5 18V9A1.5 1.5 0 0 1 4 7.5z"/><circle cx="12" cy="13" r="3.6"/></svg>Take photo</button>
      </div>
      <p class="npx-privacy"><svg class="npx-ico" viewBox="0 0 24 24" aria-hidden="true"><rect x="5" y="11" width="14" height="9.5" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/></svg>Your photo stays on your device. It is only uploaded if you choose to share it in our gallery.</p>
    </div>
    <div class="npx-tips">
      <div><b>Good light</b>Daylight near a window gives the most real-looking result.</div>
      <div><b>Show your nails</b><span data-copy="tip2">Back of the hand facing the camera, fingers apart.</span></div>
      <div><b>Fix any nail</b>Tap a nail, then drag, pinch or use the buttons to fit it.</div>
    </div>
  </section>

  <section data-view="camera" hidden>
    <div class="npx-cam">
      <video playsinline autoplay muted></video>
      <div class="npx-actions">
        <button type="button" class="npx-btn primary" data-act="snap"><svg class="npx-ico" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7.5h3.2L9 5h6l1.8 2.5H20a1.5 1.5 0 0 1 1.5 1.5v9A1.5 1.5 0 0 1 20 19.5H4A1.5 1.5 0 0 1 2.5 18V9A1.5 1.5 0 0 1 4 7.5z"/><circle cx="12" cy="13" r="3.6"/></svg>Capture</button>
        <button type="button" class="npx-btn" data-act="flip"><svg class="npx-ico" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 11a8 8 0 0 0-14.3-4L4 9M4 4v5h5M4 13a8 8 0 0 0 14.3 4l1.7-2M20 20v-5h-5"/></svg>Flip</button>
        <button type="button" class="npx-btn" data-act="cancel">Cancel</button>
      </div>
    </div>
  </section>

  <section class="npx-editor" data-view="editor" hidden>
    <div class="npx-left">
    <div class="npx-stage">
      <canvas aria-label="Your photo with nail designs"></canvas>
      <canvas class="npx-loupe" width="264" height="264" aria-hidden="true"></canvas>
      <div class="npx-status" role="status" aria-live="polite"></div>
    </div>
    <div class="npx-bar">
      <div class="npx-quick">
        <button type="button" class="npx-qb" data-act="addmode" aria-pressed="false"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg><span>Add nail</span></button>
        <button type="button" class="npx-qb" data-act="undo" disabled><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 14 4 9l5-5"/><path d="M4 9h11a5 5 0 0 1 0 10h-3"/></svg><span>Undo</span></button>
        <button type="button" class="npx-qb" data-act="redetect"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8z"/></svg><span>Auto-find</span></button>
      </div>
      <div class="npx-tools" hidden>
        <p class="npx-tools-h">Adjust this nail. Tip: pinch with two fingers to resize, twist to turn.</p>
        <button type="button" class="npx-tb" data-tool="smaller"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="8"/><path d="M8.5 12h7"/></svg>Smaller</button>
        <button type="button" class="npx-tb" data-tool="bigger"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="8"/><path d="M8.5 12h7M12 8.5v7"/></svg>Bigger</button>
        <button type="button" class="npx-tb" data-tool="shorter"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 4v16M8 8l4-4 4 4M8 16l4 4 4-4"/><path d="M6 12h12" opacity=".35"/></svg>Shorter</button>
        <button type="button" class="npx-tb" data-tool="longer"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2v20M8 6l4-4 4 4M8 18l4 4 4-4"/></svg>Longer</button>
        <button type="button" class="npx-tb" data-tool="left"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5"/></svg>Turn left</button>
        <button type="button" class="npx-tb" data-tool="right"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M21 12a9 9 0 1 1-3-6.7L21 8"/><path d="M21 3v5h-5"/></svg>Turn right</button>
        <button type="button" class="npx-tb del" data-tool="delete"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"/></svg>Delete</button>
        <button type="button" class="npx-tb done" data-tool="done"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>Done</button>
      </div>
    </div>
    </div>
    <div class="npx-panel">
      <h4>Pick a design</h4>
      <div class="npx-chips npx-filter" data-list="filter" role="group" aria-label="Design type"></div>
      <div class="npx-grid" data-list="designs"></div>
      <h4>Nail shape</h4>
      <div class="npx-chips" data-list="shapes"></div>
      <h4>Length</h4>
      <div class="npx-chips" data-list="lengths"></div>
      <h4>All nails</h4>
      <div class="npx-range"><span>Size</span><input type="range" min="60" max="150" value="100" data-ctl="size" aria-label="Nail size"></div>
      <div class="npx-range"><span>Turn</span><input type="range" min="-45" max="45" value="0" data-ctl="turn" aria-label="Nail rotation"></div>
      <p class="npx-hint">Tap a nail to select it, then drag it into place or use the buttons under the photo. Use Add nail for any nail that was missed.</p>
      <div class="npx-row">
        <button type="button" class="npx-btn primary" data-act="download"><svg class="npx-ico" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 4v12M7 11l5 5 5-5M4 20h16"/></svg>Save image</button>
        <button type="button" class="npx-btn" data-act="share" hidden>Share</button>
        <button type="button" class="npx-btn" data-act="gallery">Add to gallery</button>
        <button type="button" class="npx-btn small" data-act="clear">Clear all</button>
        <button type="button" class="npx-btn small" data-act="new">New photo</button>
      </div>
    </div>
  </section>
</div>

<script>
(function(){
  var root=document.getElementById('npx'); if(!root||root.dataset.ready) return; root.dataset.ready='1';
  var $=function(s){return root.querySelector(s)}, $$=function(s){return Array.prototype.slice.call(root.querySelectorAll(s))};
  var MP='https://cdn.jsdelivr.net/npm/@mediapipe/tasks-vision@0.10.14';
  var MODEL='https://storage.googleapis.com/mediapipe-models/hand_landmarker/hand_landmarker/float16/1/hand_landmarker.task';

  /* ---------- designs ---------- */
  function lin(c,L,stops){var g=c.createLinearGradient(0,0,0,-L);stops.forEach(function(s){g.addColorStop(s[0],s[1])});return g}
  function solid(col){return function(c,w,L){c.fillStyle=col;c.fillRect(-w,-L*1.2,w*2,L*1.6)}}
  function rnd(seed){return function(){seed=(seed*16807)%2147483647;return seed/2147483647}}
  function base(c,w,L,col){c.fillStyle=col;c.fillRect(-w,-L*1.2,w*2,L*1.6)}
  function tipPath(c,w,L,d,k){c.beginPath();c.moveTo(-w,-L*d);c.quadraticCurveTo(0,-L*k,w,-L*d);c.lineTo(w,-L*1.3);c.lineTo(-w,-L*1.3);c.closePath()}
  function sparkle(c,w,L,seed,cols,sz){var r=rnd(seed),n=Math.round(w*L/10);for(var i=0;i<n;i++){c.fillStyle=cols[Math.floor(r()*cols.length)];var s=Math.max(1,w*sz*(r()+.4));c.fillRect((r()*2-1)*w,-r()*L*1.2,s,s)}}
  function star(c,x,y,r,col){c.fillStyle=col;c.beginPath();for(var i=0;i<8;i++){var a=i*Math.PI/4,rr=i%2?r*.38:r;c.lineTo(x+Math.cos(a-Math.PI/2)*rr,y+Math.sin(a-Math.PI/2)*rr)}c.closePath();c.fill()}
  var DESIGNS=[
    {id:'berry',cat:'color',name:'Berry Crush',draw:solid('#C8356B')},
    {id:'red',cat:'color',name:'Classic Red',draw:solid('#B3122B')},
    {id:'nude',cat:'color',name:'Nude Latte',draw:solid('#D7A592')},
    {id:'milky',cat:'color',name:'Milky Pink',draw:function(c,w,L){c.fillStyle='rgba(248,214,222,.92)';c.fillRect(-w,-L*1.2,w*2,L*1.6)}},
    {id:'lilac',cat:'color',name:'Lilac Dream',draw:solid('#B59BDF')},
    {id:'matcha',cat:'color',name:'Matcha',draw:solid('#9DB894')},
    {id:'midnight',cat:'color',name:'Midnight',draw:solid('#1F1A2E')},
    {id:'french',cat:'french',name:'French Tip',draw:function(c,w,L){c.fillStyle='rgba(247,214,220,.9)';c.fillRect(-w,-L*1.2,w*2,L*1.6);c.fillStyle='#FFFDFB';c.beginPath();c.moveTo(-w,-L*.72);c.quadraticCurveTo(0,-L*.58,w,-L*.72);c.lineTo(w,-L*1.3);c.lineTo(-w,-L*1.3);c.fill()}},
    {id:'colorfrench',cat:'french',name:'Berry French',draw:function(c,w,L){c.fillStyle='#E9C3B6';c.fillRect(-w,-L*1.2,w*2,L*1.6);c.fillStyle='#C8356B';c.beginPath();c.moveTo(-w,-L*.74);c.quadraticCurveTo(0,-L*.6,w,-L*.74);c.lineTo(w,-L*1.3);c.lineTo(-w,-L*1.3);c.fill()}},
    {id:'ombre',cat:'french',name:'Baby Boomer',draw:function(c,w,L){c.fillStyle=lin(c,L,[[0,'#F2C4CE'],[.45,'#F7DDE2'],[1,'#FFFFFF']]);c.fillRect(-w,-L*1.2,w*2,L*1.6)}},
    {id:'sunset',cat:'french',name:'Sunset Ombré',draw:function(c,w,L){c.fillStyle=lin(c,L,[[0,'#FF8A5C'],[.55,'#F4567C'],[1,'#C8356B']]);c.fillRect(-w,-L*1.2,w*2,L*1.6)}},
    {id:'chrome',cat:'trend',name:'Glazed Chrome',draw:function(c,w,L){c.fillStyle='#F4ECEA';c.fillRect(-w,-L*1.2,w*2,L*1.6);var g=c.createLinearGradient(-w,0,w,-L);g.addColorStop(0,'rgba(255,190,220,.55)');g.addColorStop(.45,'rgba(255,255,255,.95)');g.addColorStop(.6,'rgba(190,215,255,.5)');g.addColorStop(1,'rgba(255,200,225,.6)');c.fillStyle=g;c.fillRect(-w,-L*1.2,w*2,L*1.6)}},
    {id:'glitter',cat:'art',name:'Gold Glitter',draw:function(c,w,L){c.fillStyle='#2A1F2D';c.fillRect(-w,-L*1.2,w*2,L*1.6);var r=rnd(7),n=Math.round(w*L/14);for(var i=0;i<n;i++){c.fillStyle=r()>.5?'#F3D27A':'#FFF1C2';var s=Math.max(1,w*.06*r());c.fillRect((r()*2-1)*w,-r()*L*1.15,s,s)}}},
    {id:'heart',cat:'art',name:'Pixel Heart',draw:function(c,w,L){c.fillStyle='#C8356B';c.fillRect(-w,-L*1.2,w*2,L*1.6);var p=['.XX.XX.','XXXXXXX','XXXXXXX','.XXXXX.','..XXX..','...X...'],u=w*.11,x0=-3.5*u,y0=-L*.62;c.fillStyle='#F9D3DF';p.forEach(function(row,ri){for(var ci=0;ci<7;ci++)if(row[ci]==='X')c.fillRect(x0+ci*u,y0+ri*u,u+.5,u+.5)})}},
    {id:'dots',cat:'art',name:'Polka Dots',draw:function(c,w,L){c.fillStyle='#FFF7F2';c.fillRect(-w,-L*1.2,w*2,L*1.6);c.fillStyle='#1F1A2E';var s=w*.32;for(var y=-s*.6,row=0;y>-L*1.1;y-=s,row++)for(var x=-w+(row%2?s/2:0);x<w;x+=s){c.beginPath();c.arc(x,y,w*.07,0,7);c.fill()}}},
    {id:'marble',cat:'art',name:'White Marble',draw:function(c,w,L){c.fillStyle='#F8F6F4';c.fillRect(-w,-L*1.2,w*2,L*1.6);var r=rnd(11);c.strokeStyle='rgba(120,110,120,.55)';c.lineCap='round';for(var i=0;i<4;i++){c.lineWidth=Math.max(.6,w*.03*(r()+.3));c.beginPath();var x=(r()*2-1)*w,y=0;c.moveTo(x,y);for(var k=0;k<4;k++){x+=(r()*2-1)*w*.7;y-=L*.3;c.quadraticCurveTo(x+(r()-.5)*w,y+L*.15,x,y)}c.stroke()}c.strokeStyle='rgba(212,175,95,.7)';c.lineWidth=Math.max(.6,w*.025);c.beginPath();c.moveTo(-w*.6,-L*.1);c.quadraticCurveTo(0,-L*.5,w*.5,-L*.95);c.stroke()}},
    /* --- Pinterest-trend designs (original renders) --- */
    {id:'chromefrench',cat:'french',isNew:1,name:'Chrome French',draw:function(c,w,L){base(c,w,L,'#EBCFC3');tipPath(c,w,L,.74,.6);var g=c.createLinearGradient(-w,0,w,0);g.addColorStop(0,'#9EA3AE');g.addColorStop(.35,'#F7F7FA');g.addColorStop(.55,'#C3C7D0');g.addColorStop(.8,'#FFFFFF');g.addColorStop(1,'#A6ABB6');c.fillStyle=g;c.fill()}},
    {id:'glitterfrench',cat:'french',isNew:1,name:'Glitter French',draw:function(c,w,L){base(c,w,L,'#F0D6CC');c.save();tipPath(c,w,L,.7,.56);c.clip();c.fillStyle='#E7C873';c.fillRect(-w,-L*1.3,w*2,L*.7);sparkle(c,w,L,23,['#FFF4C9','#C99A3C','#FFFFFF'],.08);c.restore()}},
    {id:'cateye',cat:'trend',isNew:1,name:'Velvet Cat-Eye',draw:function(c,w,L){base(c,w,L,'#4A0F2B');var g=c.createLinearGradient(-w,-L*.15,w,-L*.95);g.addColorStop(0,'rgba(255,160,200,0)');g.addColorStop(.38,'rgba(255,160,200,0)');g.addColorStop(.5,'rgba(255,196,222,.95)');g.addColorStop(.62,'rgba(255,160,200,0)');g.addColorStop(1,'rgba(255,160,200,0)');c.fillStyle=g;c.fillRect(-w,-L*1.2,w*2,L*1.6);sparkle(c,w,L,5,['rgba(255,220,235,.7)'],.03)}},
    {id:'aura',cat:'trend',isNew:1,name:'Aura Glow',draw:function(c,w,L){base(c,w,L,'#F8D9E3');var g=c.createRadialGradient(0,-L*.48,0,0,-L*.48,w*1.25);g.addColorStop(0,'rgba(200,53,107,.95)');g.addColorStop(.45,'rgba(236,110,160,.55)');g.addColorStop(1,'rgba(248,217,227,0)');c.fillStyle=g;c.fillRect(-w,-L*1.2,w*2,L*1.6)}},
    {id:'cherry',cat:'art',isNew:1,name:'Cherry Pop',draw:function(c,w,L){base(c,w,L,'#F4DDD3');c.strokeStyle='#3E6B35';c.lineWidth=Math.max(1,w*.07);c.lineCap='round';c.beginPath();c.moveTo(-w*.28,-L*.38);c.quadraticCurveTo(-w*.1,-L*.62,w*.08,-L*.74);c.moveTo(w*.3,-L*.33);c.quadraticCurveTo(w*.2,-L*.6,w*.08,-L*.74);c.stroke();c.fillStyle='#5E9A4C';c.beginPath();c.ellipse(w*.26,-L*.76,w*.17,w*.08,-.5,0,7);c.fill();[[-w*.28,-L*.36],[w*.3,-L*.31]].forEach(function(p){c.fillStyle='#C8102E';c.beginPath();c.arc(p[0],p[1],w*.24,0,7);c.fill();c.fillStyle='rgba(255,255,255,.75)';c.beginPath();c.arc(p[0]-w*.08,p[1]-w*.08,w*.06,0,7);c.fill()})}},
    {id:'daisy',cat:'art',isNew:1,name:'Daisy',draw:function(c,w,L){base(c,w,L,'#F9E6EC');var cx=0,cy=-L*.5,r=w*.36;c.fillStyle='#FFFFFF';for(var i=0;i<8;i++){var a=i*Math.PI/4;c.beginPath();c.ellipse(cx+Math.cos(a)*r,cy+Math.sin(a)*r,w*.27,w*.13,a,0,7);c.fill()}c.fillStyle='#F2C230';c.beginPath();c.arc(cx,cy,w*.2,0,7);c.fill();c.fillStyle='rgba(180,120,20,.35)';c.beginPath();c.arc(cx+w*.04,cy+w*.04,w*.08,0,7);c.fill()}},
    {id:'bow',cat:'art',isNew:1,name:'Coquette Bow',draw:function(c,w,L){base(c,w,L,'#FBEFF2');var y=-L*.56,s=w*.4;c.fillStyle='#E8789E';c.strokeStyle='rgba(150,30,80,.45)';c.lineWidth=Math.max(.6,w*.03);[-1,1].forEach(function(k){c.beginPath();c.moveTo(0,y);c.bezierCurveTo(k*s*1.3,y-s*1.0,k*s*1.6,y+s*.6,0,y);c.fill();c.stroke();c.beginPath();c.moveTo(0,y);c.quadraticCurveTo(k*s*.5,y+s*1.1,k*s*.75,y+s*1.6);c.lineTo(k*s*.35,y+s*1.5);c.quadraticCurveTo(k*s*.2,y+s*.9,0,y);c.fill();c.stroke()});c.beginPath();c.arc(0,y,s*.22,0,7);c.fill();c.stroke()}},
    {id:'stars',cat:'art',isNew:1,name:'Starry Night',draw:function(c,w,L){base(c,w,L,'#1C2340');var r=rnd(5);for(var i=0;i<6;i++){star(c,(r()*1.6-.8)*w,-(r()*.9+.12)*L,w*(.09+r()*.1),r()>.4?'#F2CF6B':'#FFFFFF')}}},
    {id:'tortoise',cat:'art',isNew:1,name:'Tortoiseshell',draw:function(c,w,L){base(c,w,L,'#C9853F');var r=rnd(13);for(var i=0;i<14;i++){c.fillStyle=r()>.5?'rgba(84,38,12,.75)':'rgba(140,70,24,.6)';c.beginPath();c.ellipse((r()*2-1)*w,-r()*L*1.1,w*(.15+r()*.25),w*(.1+r()*.18),r()*3,0,7);c.fill()}c.fillStyle='rgba(255,200,120,.25)';c.fillRect(-w,-L*1.2,w*2,L*1.6)}},
    {id:'leopard',cat:'art',isNew:1,name:'Leopard',draw:function(c,w,L){base(c,w,L,'#E8C8A4');var r=rnd(17);for(var i=0;i<9;i++){var x=(r()*2-1)*w*.9,y=-(r()*.95+.08)*L,s=w*(.13+r()*.08);c.fillStyle='#B57A4C';c.beginPath();c.ellipse(x,y,s,s*.8,r()*3,0,7);c.fill();c.strokeStyle='#3B2215';c.lineWidth=Math.max(1,s*.42);c.lineCap='round';c.beginPath();c.arc(x,y,s*1.05,r()*6,r()*6+3.6);c.stroke()}}},
    {id:'checker',cat:'art',isNew:1,name:'Checkerboard',draw:function(c,w,L){base(c,w,L,'#FFF6F8');c.fillStyle='#F2A7BF';var q=w*.5;for(var y=0,row=0;y>-L*1.25;y-=q,row++)for(var x=-w,col=0;x<w;x+=q,col++)if((row+col)%2===0)c.fillRect(x,y-q,q,q)}},
    {id:'swirl',cat:'art',isNew:1,name:'Retro Swirl',draw:function(c,w,L){base(c,w,L,'#F6E5DC');c.lineCap='round';[['#C8356B',0],['#FF8A5C',.26],['#B59BDF',.52]].forEach(function(p){c.strokeStyle=p[0];c.lineWidth=Math.max(1.2,w*.16);c.beginPath();var o=p[1]*w;c.moveTo(-w*1.1+o,L*.05);c.bezierCurveTo(w*.9+o,-L*.25,-w*.9+o,-L*.6,w*.8+o,-L*1.1);c.stroke()})}},
    {id:'mocha',cat:'color',isNew:1,name:'Mocha Mousse',draw:solid('#7B5444')},
    {id:'butter',cat:'color',isNew:1,name:'Butter Yellow',draw:solid('#F2DB8C')},
    {id:'cherryred',cat:'color',isNew:1,name:'Cherry Mocha',draw:solid('#6E1423')},
    {id:'strawberry',cat:'french',isNew:1,name:'Strawberry Milk',draw:function(c,w,L){c.fillStyle=lin(c,L,[[0,'#FBE3EA'],[.6,'#F6B8CB'],[1,'#EF8FAE']]);c.fillRect(-w,-L*1.2,w*2,L*1.6);sparkle(c,w,L,9,['rgba(255,255,255,.85)'],.05)}}
  ];
  var SHAPES=[['almond','Almond'],['oval','Oval'],['square','Square'],['coffin','Coffin'],['stiletto','Stiletto']];
  var LENGTHS=[['short','Short',1],['medium','Medium',1.3],['long','Long',1.65]];

  /* nail outline in local coords: cuticle at y=0, tip at y=-L, width w */
  function shapePath(c,shape,w,L){
    var h=w/2,cut=w*.22;c.beginPath();c.moveTo(-h,-L*.08);
    c.bezierCurveTo(-h,cut*.9,h,cut*.9,h,-L*.08); /* rounded cuticle */
    if(shape==='square'){var r=w*.18;c.lineTo(h,-L+r);c.quadraticCurveTo(h,-L,h-r,-L);c.lineTo(-h+r,-L);c.quadraticCurveTo(-h,-L,-h,-L+r)}
    else if(shape==='coffin'){c.lineTo(h*1.0,-L*.55);c.lineTo(h*.62,-L);c.lineTo(-h*.62,-L);c.lineTo(-h,-L*.55)}
    else if(shape==='stiletto'){c.lineTo(h,-L*.42);c.bezierCurveTo(h,-L*.72,h*.25,-L*.92,0,-L);c.bezierCurveTo(-h*.25,-L*.92,-h,-L*.72,-h,-L*.42)}
    else if(shape==='oval'){c.lineTo(h,-L*.62);c.bezierCurveTo(h,-L*.98,-h,-L*.98,-h,-L*.62)}
    else {c.lineTo(h,-L*.5);c.bezierCurveTo(h,-L*.85,h*.42,-L,0,-L);c.bezierCurveTo(-h*.42,-L,-h,-L*.85,-h,-L*.5)}
    c.closePath();
  }

  /* ---------- state ---------- */
  var S={part:'hand',design:'berry',shape:'almond',length:'medium',size:1,turn:0,img:null,nails:[],sel:-1,stream:null,facing:'environment',lm:null,add:false,hist:[],filter:'all'};
  var canvas=$('.npx-stage canvas'),ctx=canvas.getContext('2d'),status=$('.npx-status');
  function setStatus(t){status.textContent=t||'';status.hidden=!t}
  function view(v){$$('[data-view]').forEach(function(el){el.hidden=el.dataset.view!==v})}
  function lenF(){for(var i=0;i<LENGTHS.length;i++)if(LENGTHS[i][0]===S.length)return LENGTHS[i][2];return 1}
  function design(){for(var i=0;i<DESIGNS.length;i++)if(DESIGNS[i].id===S.design)return DESIGNS[i];return DESIGNS[0]}

  function drawNail(c,n,des,shape,selected){
    var w=n.w*S.size*(n.ws||1),L=n.l*S.size*lenF()*(n.ws||1)*(n.ls||1);
    c.save();c.translate(n.x,n.y);c.rotate(n.a+Math.PI/2+(S.turn+(n.t||0))*Math.PI/180);
    c.save();c.shadowColor='rgba(60,20,40,.35)';c.shadowBlur=w*.12;c.shadowOffsetY=w*.04;shapePath(c,shape,w,L);c.fillStyle='rgba(0,0,0,.25)';c.fill();c.restore();
    c.save();shapePath(c,shape,w,L);c.clip();des.draw(c,w/2,L);
    var g=c.createLinearGradient(-w/2,0,w/2,0);g.addColorStop(0,'rgba(255,255,255,0)');g.addColorStop(.18,'rgba(255,255,255,.55)');g.addColorStop(.3,'rgba(255,255,255,0)');g.addColorStop(.8,'rgba(0,0,0,0)');g.addColorStop(1,'rgba(0,0,0,.18)');
    c.fillStyle=g;c.fillRect(-w,-L*1.3,w*2,L*1.7);
    var e=c.createLinearGradient(0,w*.2,0,-L*.18);e.addColorStop(0,'rgba(0,0,0,.18)');e.addColorStop(1,'rgba(0,0,0,0)');c.fillStyle=e;c.fillRect(-w,-L*.2,w*2,L*.45);
    c.restore();
    shapePath(c,shape,w,L);c.lineWidth=Math.max(1,w*.025);c.strokeStyle='rgba(40,10,25,.25)';c.stroke();
    if(selected){c.setLineDash([w*.12,w*.08]);c.lineWidth=Math.max(2,w*.05);c.strokeStyle='#ffffff';c.stroke();c.setLineDash([])}
    c.restore();
  }
  function render(withSel){
    if(!S.img)return;ctx.clearRect(0,0,canvas.width,canvas.height);ctx.drawImage(S.img,0,0,canvas.width,canvas.height);
    var d=design();S.nails.forEach(function(n,i){drawNail(ctx,n,d,S.shape,withSel!==false&&i===S.sel)});
  }

  /* ---------- swatches & chips ---------- */
  function buildUI(){
    var grid=$('[data-list=designs]');
    DESIGNS.forEach(function(d){
      var b=document.createElement('button');b.type='button';b.className='npx-sw'+(d.isNew?' is-new':'');b.dataset.id=d.id;b.dataset.cat=d.cat||'';b.setAttribute('aria-pressed',d.id===S.design);b.title=d.name;
      var cv=document.createElement('canvas');cv.width=68;cv.height=100;var c=cv.getContext('2d');
      drawNail(c,{x:34,y:86,a:-Math.PI/2,w:40,l:62},d,'almond',false);
      b.appendChild(cv);var s=document.createElement('span');s.textContent=d.name;b.appendChild(s);
      b.addEventListener('click',function(){S.design=d.id;press(grid,b);render()});grid.appendChild(b);
    });
    chips($('[data-list=shapes]'),SHAPES,'shape');chips($('[data-list=lengths]'),LENGTHS,'length');
    var FIL=[['all','All'],['trend','Trending'],['color','Colours'],['french','French & ombré'],['art','Nail art']],fb=$('[data-list=filter]');
    FIL.forEach(function(f){var b=document.createElement('button');b.type='button';b.className='npx-chip';b.textContent=f[1];b.setAttribute('aria-pressed',f[0]===S.filter);
      b.addEventListener('click',function(){S.filter=f[0];press(fb,b);Array.prototype.forEach.call(grid.children,function(x){var d=DESIGNS.filter(function(z){return z.id===x.dataset.id})[0];x.hidden=!(f[0]==='all'||(f[0]==='trend'?(d.isNew||d.cat==='trend'):d.cat===f[0]))});grid.scrollLeft=0});fb.appendChild(b)});
  }
  function press(box,btn){Array.prototype.forEach.call(box.children,function(x){x.setAttribute('aria-pressed',x===btn)})}
  function chips(box,list,key){list.forEach(function(it){var b=document.createElement('button');b.type='button';b.className='npx-chip';b.textContent=it[1];b.setAttribute('aria-pressed',S[key]===it[0]);b.addEventListener('click',function(){S[key]=it[0];press(box,b);render()});box.appendChild(b)})}

  /* ---------- part toggle ---------- */
  var COPY={hand:{title:'Try nail designs on your own hand',sub:'Upload or take a photo of the back of your hand, fingers spread.',tip2:'Back of the hand facing the camera, fingers apart.'},
            foot:{title:'Try pedicure designs on your own feet',sub:'Upload or take a photo of your toes from above, in good light.',tip2:'Photo from above so every toenail is visible.'}};
  $$('.npx-seg button').forEach(function(b){b.addEventListener('click',function(){S.part=b.dataset.part;root.dataset.part=S.part;press(b.parentNode,b);var t=COPY[S.part];$('[data-copy=title]').textContent=t.title;$('[data-copy=sub]').textContent=t.sub;$('[data-copy=tip2]').textContent=t.tip2})});

  /* ---------- image input ---------- */
  function loadFile(f){if(!f||!/^image\//.test(f.type)){return}var url=URL.createObjectURL(f);var im=new Image();im.onload=function(){useImage(im);URL.revokeObjectURL(url)};im.onerror=function(){alertMsg('Sorry, that photo could not be opened. Try a JPG or PNG.')};im.src=url}
  function alertMsg(t){view('editor');setStatus(t)}
  function useImage(src){
    var W=src.naturalWidth||src.videoWidth||src.width,H=src.naturalHeight||src.videoHeight||src.height,k=Math.min(1,1600/Math.max(W,H));
    var off=document.createElement('canvas');off.width=Math.round(W*k);off.height=Math.round(H*k);off.getContext('2d').drawImage(src,0,0,off.width,off.height);
    S.img=off;canvas.width=off.width;canvas.height=off.height;S.nails=[];S.sel=-1;S.lm=null;view('editor');render();
    S.hist=[];updUndo();setAdd(S.part!=='hand');select(-1);
    if(S.part==='hand')detect();else setStatus('Tap on each toenail to add a nail. Tap a nail to move or resize it. Tap Done adding when you finish.');
  }
  $('[data-act=file]').addEventListener('change',function(e){loadFile(e.target.files[0]);e.target.value=''});
  var drop=$('.npx-drop');
  ['dragenter','dragover'].forEach(function(ev){drop.addEventListener(ev,function(e){e.preventDefault();drop.classList.add('is-over')})});
  ['dragleave','drop'].forEach(function(ev){drop.addEventListener(ev,function(e){e.preventDefault();drop.classList.remove('is-over')})});
  drop.addEventListener('drop',function(e){loadFile(e.dataTransfer.files[0])});

  /* ---------- camera ---------- */
  var video=$('video');
  function startCam(){
    if(!navigator.mediaDevices||!navigator.mediaDevices.getUserMedia){$('[data-act=file]').click();return}
    stopCam();navigator.mediaDevices.getUserMedia({video:{facingMode:S.facing,width:{ideal:1920},height:{ideal:1080}},audio:false})
      .then(function(st){S.stream=st;video.srcObject=st;view('camera')})
      .catch(function(){view('start');$('[data-act=file]').click()});
  }
  function stopCam(){if(S.stream){S.stream.getTracks().forEach(function(t){t.stop()});S.stream=null}}
  root.addEventListener('click',function(e){
    var b=e.target.closest('[data-act]');if(!b||b.tagName==='INPUT')return;var a=b.dataset.act;
    if(a==='camera')startCam();
    else if(a==='cancel'){stopCam();view('start')}
    else if(a==='flip'){S.facing=S.facing==='environment'?'user':'environment';startCam()}
    else if(a==='snap'){var c=document.createElement('canvas');c.width=video.videoWidth;c.height=video.videoHeight;c.getContext('2d').drawImage(video,0,0);stopCam();useImage(c)}
    else if(a==='new'){S.img=null;view('start')}
    else if(a==='clear'){snap();S.nails=[];select(-1);setAdd(true);render();setStatus('Tap the photo to add nails.')}
    else if(a==='addmode'){setAdd(!S.add);if(S.add){select(-1);setStatus('Tap on a nail in your photo to add a design there.')}else setStatus('')}
    else if(a==='gallery')toGallery();
    else if(a==='undo')undo();
    else if(a==='redetect'){if(S.part==='hand')detect();else setStatus('Auto-find works for hands. For feet, tap each toenail.')}
    else if(a==='download')download();
    else if(a==='share')share();
  });

  /* ---------- hand detection (MediaPipe, runs on device) ---------- */
  var landmarkerP=null;
  function getLandmarker(){
    if(!landmarkerP)landmarkerP=import(MP+'/vision_bundle.mjs').then(function(v){
      return v.FilesetResolver.forVisionTasks(MP+'/wasm').then(function(fs){
        return v.HandLandmarker.createFromOptions(fs,{baseOptions:{modelAssetPath:MODEL,delegate:'GPU'},runningMode:'IMAGE',numHands:2})
          .catch(function(){return v.HandLandmarker.createFromOptions(fs,{baseOptions:{modelAssetPath:MODEL,delegate:'CPU'},runningMode:'IMAGE',numHands:2})});
      });
    });
    return landmarkerP;
  }
  function detect(){
    setStatus('Finding your nails… (first time takes a few seconds)');
    Promise.race([getLandmarker(),new Promise(function(_,no){setTimeout(function(){no('slow')},25000)})]).then(function(lm){
      var res=lm.detect(S.img);var hands=(res&&(res.landmarks||res.handLandmarks))||[];
      if(!hands.length){setAdd(true);setStatus('We could not find a hand. Tap each nail to add a design, or try a brighter photo with fingers spread.');return}
      var W=canvas.width,H=canvas.height,nails=[];
      hands.forEach(function(p){
        var P=function(i){return{x:p[i].x*W,y:p[i].y*H}};
        var span=Math.hypot(P(5).x-P(17).x,P(5).y-P(17).y)/3; /* approx finger width */
        [[4,3,1.12],[8,7,1],[12,11,1],[16,15,.97],[20,19,.86]].forEach(function(f){
          var tip=P(f[0]),dip=P(f[1]),dx=tip.x-dip.x,dy=tip.y-dip.y,d=Math.hypot(dx,dy);if(d<2)return;
          var len=Math.max(d*.78,span*.85)*f[2],wid=Math.min(span*.74*f[2],len*.95);
          nails.push({x:dip.x+dx*.32,y:dip.y+dy*.32,a:Math.atan2(dy,dx),w:wid,l:len});
        });
      });
      snap();S.nails=nails;select(-1);setAdd(false);render();setStatus('Done! Pick a design. Tap any nail to move, resize or turn it.');
      setTimeout(function(){if(status.textContent.indexOf('Done')===0)setStatus('')},4500);
    }).catch(function(){landmarkerP=null;setAdd(true);setStatus('Auto-find is not available right now. Tap each nail to add a design.')});
  }

  /* ---------- tap / drag / pinch editing ---------- */
  var tools=$('.npx-tools'),loupe=$('.npx-loupe'),lctx=loupe.getContext('2d'),stage=$('.npx-stage');
  function pt(e){var r=canvas.getBoundingClientRect();return{x:(e.clientX-r.left)*canvas.width/r.width,y:(e.clientY-r.top)*canvas.height/r.height}}
  function scaleK(){var r=canvas.getBoundingClientRect();return canvas.width/(r.width||1)}
  function dims(n){return{w:n.w*S.size*(n.ws||1),L:n.l*S.size*lenF()*(n.ws||1)*(n.ls||1),th:n.a+Math.PI/2+(S.turn+(n.t||0))*Math.PI/180}}
  function centre(n){var d=dims(n);return{x:n.x+Math.sin(d.th)*d.L/2,y:n.y-Math.cos(d.th)*d.L/2}}
  function hit(p,touch){
    for(var i=S.nails.length-1;i>=0;i--){var n=S.nails[i],d=dims(n),ang=-d.th,dx=p.x-n.x,dy=p.y-n.y,lx=dx*Math.cos(ang)-dy*Math.sin(ang),ly=dx*Math.sin(ang)+dy*Math.cos(ang);if(Math.abs(lx)<d.w*.6&&ly<d.w*.35&&ly>-d.L*1.05)return i}
    /* fingers are bigger than small nails: take the nearest nail within reach */
    var best=-1,bd=Infinity,reach=(touch?30:12)*scaleK();
    S.nails.forEach(function(n,i){var c=centre(n),d=dims(n),dist=Math.hypot(p.x-c.x,p.y-c.y);if(dist<Math.max(reach,d.L*.75)&&dist<bd){bd=dist;best=i}});
    return best}
  function defaultNail(p){
    var base=Math.min(canvas.width,canvas.height),last=S.nails[S.nails.length-1];var w=last?last.w*(last.ws||1):base*(S.part==='foot'?.08:.075);
    return{x:p.x,y:p.y+w*.62,a:-Math.PI/2,w:w,l:w*1.25};
  }
  /* undo history */
  function snap(){S.hist.push(JSON.stringify(S.nails));if(S.hist.length>40)S.hist.shift();updUndo()}
  function undo(){if(!S.hist.length)return;S.nails=JSON.parse(S.hist.pop());select(-1);render();updUndo()}
  function updUndo(){$('[data-act=undo]').disabled=!S.hist.length}
  function setAdd(on){S.add=!!on;var b=$('[data-act=addmode]');b.setAttribute('aria-pressed',S.add);b.querySelector('span').textContent=S.add?'Done adding':'Add nail'}
  function select(i){S.sel=i;tools.hidden=i<0;render()}

  var ptrs={},drag=null,pinch=null,moved=false;
  function startPinch(){var ids=Object.keys(ptrs);if(ids.length<2||S.sel<0)return;var a=ptrs[ids[0]],b=ptrs[ids[1]],n=S.nails[S.sel];snap();
    pinch={d:Math.hypot(a.x-b.x,a.y-b.y)||1,ang:Math.atan2(b.y-a.y,b.x-a.x),ws:n.ws||1,t:n.t||0};drag=null;hideLoupe()}
  canvas.addEventListener('pointerdown',function(e){if(!S.img)return;e.preventDefault();try{canvas.setPointerCapture(e.pointerId)}catch(_){}var p=pt(e);ptrs[e.pointerId]=p;
    if(Object.keys(ptrs).length===2){if(S.sel<0){var j=hit(p,true);if(j>-1)select(j)}startPinch();return}
    var touch=e.pointerType!=='mouse',i=hit(p,touch);moved=false;
    if(i>-1){select(i);var n=S.nails[i];drag={i:i,ox:p.x-n.x,oy:p.y-n.y,touch:touch,snapped:false}}
    else if(S.add){snap();var nn=defaultNail(p);S.nails.push(nn);select(S.nails.length-1);setStatus('');drag={i:S.sel,ox:p.x-nn.x,oy:p.y-nn.y,touch:touch,snapped:true}}
    else{drag=null;select(-1);if(S.nails.length)setStatus('Tap a nail to adjust it, or tap Add nail to place a new one.');else{setAdd(true);setStatus('Tap the photo to add a nail.')}}
  });
  canvas.addEventListener('pointermove',function(e){if(!ptrs[e.pointerId])return;var p=pt(e);ptrs[e.pointerId]=p;
    if(pinch&&S.sel>-1){var ids=Object.keys(ptrs);if(ids.length<2)return;var a=ptrs[ids[0]],b=ptrs[ids[1]],n=S.nails[S.sel];
      n.ws=Math.max(.3,Math.min(3,pinch.ws*Math.hypot(a.x-b.x,a.y-b.y)/pinch.d));n.t=pinch.t+(Math.atan2(b.y-a.y,b.x-a.x)-pinch.ang)*180/Math.PI;render();return}
    if(!drag)return;var n2=S.nails[drag.i];if(!moved&&Math.hypot(p.x-(n2.x+drag.ox),p.y-(n2.y+drag.oy))<4*scaleK())return;
    if(!drag.snapped){snap();drag.snapped=true}moved=true;n2.x=p.x-drag.ox;n2.y=p.y-drag.oy;render();if(drag.touch)showLoupe(e,centre(n2))});
  function endPtr(e){delete ptrs[e.pointerId];if(Object.keys(ptrs).length<2)pinch=null;if(!Object.keys(ptrs).length){drag=null;hideLoupe()}}
  canvas.addEventListener('pointerup',endPtr);canvas.addEventListener('pointercancel',endPtr);
  canvas.addEventListener('contextmenu',function(e){e.preventDefault()});

  /* magnifier above the finger while dragging, so the nail is never hidden */
  function showLoupe(e,c){var sr=stage.getBoundingClientRect(),size=132,k=scaleK(),zoom=2.4,src=size/zoom*k;
    var x=e.clientX-sr.left-size/2,y=e.clientY-sr.top-size-46;if(y<4)y=e.clientY-sr.top+46;x=Math.max(4,Math.min(sr.width-size-4,x));
    loupe.style.transform='translate('+x+'px,'+y+'px)';loupe.classList.add('on');
    lctx.fillStyle='#FFF5F8';lctx.fillRect(0,0,264,264);lctx.drawImage(canvas,c.x-src/2,c.y-src/2,src,src,0,0,264,264);
    lctx.strokeStyle='rgba(255,255,255,.9)';lctx.lineWidth=2;lctx.beginPath();lctx.moveTo(132,112);lctx.lineTo(132,152);lctx.moveTo(112,132);lctx.lineTo(152,132);lctx.stroke()}
  function hideLoupe(){loupe.classList.remove('on')}

  /* buttons under the photo: tap for one step, hold to keep going */
  var STEP={smaller:function(n){n.ws=Math.max(.3,(n.ws||1)/1.05)},bigger:function(n){n.ws=Math.min(3,(n.ws||1)*1.05)},
    shorter:function(n){n.ls=Math.max(.5,(n.ls||1)/1.06)},longer:function(n){n.ls=Math.min(2.4,(n.ls||1)*1.06)},
    left:function(n){n.t=(n.t||0)-3},right:function(n){n.t=(n.t||0)+3}};
  var hold=null;
  function runTool(name,first){var n=S.nails[S.sel];if(!n)return;
    if(name==='delete'){snap();S.nails.splice(S.sel,1);select(-1);return}
    if(name==='done'){select(-1);return}
    if(first)snap();STEP[name](n);render()}
  $$('.npx-tb').forEach(function(b){var name=b.dataset.tool;
    b.addEventListener('pointerdown',function(e){e.preventDefault();runTool(name,true);if(!STEP[name])return;b.classList.add('is-held');
      var t0=setTimeout(function(){hold=setInterval(function(){runTool(name,false)},70)},380);hold=t0;b._t0=t0});
    ['pointerup','pointerleave','pointercancel'].forEach(function(ev){b.addEventListener(ev,function(){clearTimeout(b._t0);clearInterval(hold);hold=null;b.classList.remove('is-held')})});
    b.addEventListener('click',function(e){if(e.detail===0)runTool(name,true)}); /* keyboard */
  });
  $('[data-ctl=size]').addEventListener('input',function(e){S.size=e.target.value/100;render()});
  $('[data-ctl=turn]').addEventListener('input',function(e){S.turn=+e.target.value;render()});
  document.addEventListener('pointerdown',function(e){if(S.sel>-1&&!root.contains(e.target))select(-1)});

  /* ---------- save / share ---------- */
  function finalCanvas(){render(false);var c=document.createElement('canvas');c.width=canvas.width;c.height=canvas.height;var x=c.getContext('2d');x.drawImage(canvas,0,0);
    var fs=Math.max(14,Math.round(c.width*.028)),pad=fs*.7;x.font='600 '+fs+'px Poppins, system-ui, sans-serif';var t='nailpixa.com',tw=x.measureText(t).width;
    x.fillStyle='rgba(255,255,255,.85)';var bx=c.width-tw-pad*3,by=c.height-fs-pad*2.4;x.beginPath();if(x.roundRect)x.roundRect(bx,by,tw+pad*2,fs+pad*1.4,fs);else x.rect(bx,by,tw+pad*2,fs+pad*1.4);x.fill();
    x.fillStyle='#C8356B';x.fillText(t,bx+pad,by+fs+pad*.35);render();return c}
  function download(){var c=finalCanvas();c.toBlob(function(b){var a=document.createElement('a');a.href=URL.createObjectURL(b);a.download='nailpixa-'+design().id+'.png';document.body.appendChild(a);a.click();setTimeout(function(){URL.revokeObjectURL(a.href);a.remove()},1000)},'image/png')}
  function share(){var c=finalCanvas();c.toBlob(function(b){var f=new File([b],'nailpixa-'+design().id+'.png',{type:'image/png'});navigator.share({files:[f],title:'My Nailpixa nails',text:'Tried this on at nailpixa.com'}).catch(function(){})},'image/png')}
  /* opens the gallery form with this picture; nothing is uploaded until the visitor sends it */
  function toGallery(){if(!S.nails.length){setStatus('Add a nail design first, then share it.');return}
    var c=finalCanvas(),k=Math.min(1,1400/Math.max(c.width,c.height)),o=document.createElement('canvas');o.width=Math.round(c.width*k);o.height=Math.round(c.height*k);o.getContext('2d').drawImage(c,0,0,o.width,o.height);
    try{sessionStorage.setItem('npShare',JSON.stringify({img:o.toDataURL('image/jpeg',.86),part:S.part,caption:design().name+' try-on'}));location.href='/gallery/#share'}catch(e){setStatus('This photo is too big to pass on. Save the image, then add it on the Gallery page.')}}
  try{if(navigator.canShare&&navigator.canShare({files:[new File([''],'x.png',{type:'image/png'})]}))$('[data-act=share]').hidden=false}catch(e){}

  /* warm up the hand model as soon as she starts picking a photo */
  function warm(){if(S.part==='hand')getLandmarker().catch(function(){landmarkerP=null})}
  $('.npx-drop label').addEventListener('pointerdown',warm);$('[data-act=camera]').addEventListener('pointerdown',warm);

  buildUI();setStatus('');
})();
</script>
</div>
<?php
	return ob_get_clean();
} );
