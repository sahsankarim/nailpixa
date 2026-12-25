/**
 * Nailpixa pages: styles for About, Contact, Blog and posts, the contact form mailer,
 * the blog header, the post feature image, the end-of-post call to action and related posts.
 */

/* the inbox that receives contact form messages (never printed on the site) */
define( 'NP_CONTACT_TO', 'your-inbox@example.com' );

add_action( 'wp_head', function () { ?>
<style id="nailpixa-pages">
/* ===== Nailpixa page designs: About, Contact, Blog, Posts ===== */
::selection{background:var(--np-blush);color:var(--np-plum)}
html{scrollbar-color:#E3A3BA #FFF5F8}
input,textarea{caret-color:var(--np-berry)}
a:focus-visible,button:focus-visible,input:focus-visible,textarea:focus-visible,summary:focus-visible,label:focus-within{outline:2px solid var(--np-berry);outline-offset:3px}

/* designed pages take the full width */
.np-designed .site-content>.ast-container{max-width:100%;padding:0}
.np-designed .site-content .ast-article-single,.np-designed .site-content .ast-article-post{padding:0!important;margin:0!important;background:transparent!important;border-radius:0!important}
.np-designed .entry-content{margin:0}
.np-designed .entry-content>*{margin-top:0;margin-bottom:0}
.np-designed #primary{margin:0;padding:0}
.np-page{color:var(--np-plum);font-size:17px;line-height:1.65}
.np-wrap{max-width:1160px;margin:0 auto;padding:0 28px}
.np-sec{padding:clamp(72px,9vw,120px) 0}
.np-soft{background:var(--np-soft)}
.np-page h1,.np-page h2,.np-page h3{color:var(--np-plum);font-weight:600;margin:0}
.np-h1{font-size:clamp(40px,5.6vw,72px);line-height:1.04;letter-spacing:-.035em;text-wrap:balance}
.np-h2{font-size:clamp(30px,3.6vw,46px);line-height:1.1;letter-spacing:-.03em;text-wrap:balance}
.np-h1 em,.np-h2 em{font-family:"Playfair Display",Georgia,serif;font-style:italic;font-weight:700;color:var(--np-berry);letter-spacing:-.01em}
.np-lede{font-size:clamp(18px,1.6vw,21px);line-height:1.6;color:#5E3A54;max-width:34em;margin:22px 0 0}
.np-muted{color:#6E4A63}
.np-ico{width:24px;height:24px;flex:none;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}

/* buttons */
.np-actions{display:flex;flex-wrap:wrap;gap:12px;margin-top:34px}
.np-btn{display:inline-flex;align-items:center;justify-content:center;gap:10px;min-height:52px;padding:0 26px;border-radius:999px;font:600 16px/1 Poppins,sans-serif;text-decoration:none!important;cursor:pointer;border:1.5px solid transparent;transition:transform .2s cubic-bezier(.16,1,.3,1),background-color .2s,color .2s,box-shadow .2s}
.np-btn .np-ico{width:20px;height:20px;transition:transform .25s cubic-bezier(.16,1,.3,1)}
.np-btn:hover .np-ico{transform:translateX(3px)}
.np-btn:active{transform:translateY(1px) scale(.98)}
.np-btn--main{background:var(--np-berry);color:#fff!important;box-shadow:0 12px 26px -14px rgba(200,53,107,.75)}
.np-btn--main:hover{background:var(--np-plum);transform:translateY(-1px);box-shadow:0 16px 30px -16px rgba(59,20,48,.6)}
.np-btn--ghost{background:#fff;color:var(--np-berry)!important;border-color:#E9B7C9}
.np-btn--ghost:hover{border-color:var(--np-berry);transform:translateY(-1px)}
.np-link{color:var(--np-berry)!important;font-weight:600;text-decoration:none!important;background:linear-gradient(currentColor,currentColor) 0 100%/0 1.5px no-repeat;transition:background-size .3s cubic-bezier(.16,1,.3,1)}
.np-link:hover{background-size:100% 1.5px}

/* hero */
.np-hero{padding:clamp(56px,7vw,96px) 0 clamp(64px,8vw,112px);background:var(--np-soft)}
.np-hero__grid{display:grid;grid-template-columns:1.05fr .95fr;gap:clamp(32px,5vw,72px);align-items:center}
.np-art{position:relative;background:var(--np-blush);border-radius:36px;aspect-ratio:1/1;display:grid;place-items:center;overflow:hidden}
.np-art svg{width:88%;height:auto;display:block}
.np-enter>*{animation:np-up .9s cubic-bezier(.16,1,.3,1) backwards}
.np-enter>*:nth-child(2){animation-delay:.08s}.np-enter>*:nth-child(3){animation-delay:.16s}.np-enter>*:nth-child(4){animation-delay:.24s}
@keyframes np-up{from{opacity:0;transform:translateY(18px)}}
.np-fan .np-nail{transform-box:view-box;transform-origin:240px 392px;transform:rotate(var(--a));animation:np-fan 1.2s cubic-bezier(.16,1,.3,1) backwards;animation-delay:calc(.25s + var(--i)*.06s)}
@keyframes np-fan{from{transform:rotate(0deg)}}
.np-art:hover .np-nail{transform:rotate(calc(var(--a)*1.08));transition:transform .6s cubic-bezier(.16,1,.3,1)}

/* about: story */
.np-story{display:grid;grid-template-columns:5fr 7fr;gap:clamp(32px,6vw,96px);align-items:start}
.np-story p{margin:0 0 20px;font-size:18px;line-height:1.75;max-width:38em}
.np-story .np-quote{margin:8px 0 28px;font:italic 700 clamp(26px,2.8vw,36px)/1.25 "Playfair Display",Georgia,serif;color:var(--np-berry);letter-spacing:-.01em;max-width:20em}

/* about: rows */
.np-rows{list-style:none;margin:44px 0 0;padding:0;border-top:1px solid var(--np-line)}
.np-rows li{margin:0;border-bottom:1px solid var(--np-line)}
.np-row{display:grid;grid-template-columns:64px 1fr auto;gap:24px;align-items:center;padding:30px 12px;color:var(--np-plum)!important;text-decoration:none!important;border-radius:20px;transition:background-color .25s}
.np-row:hover{background:var(--np-soft)}
.np-row__ico{width:56px;height:56px;border-radius:18px;background:var(--np-blush);color:var(--np-berry);display:grid;place-items:center;transition:transform .3s cubic-bezier(.16,1,.3,1)}
.np-row:hover .np-row__ico{transform:rotate(-6deg) scale(1.04)}
.np-row h3{font-size:clamp(20px,2vw,26px);letter-spacing:-.02em;line-height:1.25}
.np-row p{margin:6px 0 0;color:#6E4A63;font-size:16px;line-height:1.6;max-width:40em}
.np-row__go{width:48px;height:48px;border-radius:50%;border:1.5px solid #E9B7C9;display:grid;place-items:center;color:var(--np-berry);transition:background-color .25s,color .25s,transform .3s cubic-bezier(.16,1,.3,1)}
.np-row:hover .np-row__go{background:var(--np-berry);color:#fff;border-color:var(--np-berry);transform:translateX(4px)}

/* about: privacy band */
.np-band{background:var(--np-plum);color:#F7E6EE}
.np-band__grid{display:grid;grid-template-columns:auto 1fr auto;gap:clamp(24px,4vw,56px);align-items:center}
.np-band .np-h2{color:#fff}
.np-band .np-h2 em{color:var(--np-blush)}
.np-band p{margin:14px 0 0;max-width:40em;color:#EBD3DF;font-size:17px}
.np-band__lock{width:88px;height:88px;border-radius:28px;background:rgba(249,211,223,.12);color:var(--np-blush);display:grid;place-items:center}
.np-band__lock .np-ico{width:40px;height:40px}
.np-band .np-btn--ghost{background:transparent;color:#fff!important;border-color:rgba(249,211,223,.45)}
.np-band .np-btn--ghost:hover{border-color:#fff}

/* closing */
.np-close{text-align:center}
.np-close .np-lede{margin-left:auto;margin-right:auto}
.np-close .np-actions{justify-content:center}

/* contact */
.np-contact{display:grid;grid-template-columns:.95fr 1.05fr;gap:clamp(32px,5vw,80px);align-items:start}
.np-quick{margin-top:44px}
.np-quick h2{font-size:20px;letter-spacing:-.01em;margin-bottom:14px}
.np-quick details{border-top:1px solid var(--np-line);padding:4px 0}
.np-quick details:last-of-type{border-bottom:1px solid var(--np-line)}
.np-quick summary{list-style:none;cursor:pointer;display:flex;justify-content:space-between;align-items:center;gap:16px;padding:16px 0;font-weight:600;font-size:16px;min-height:44px}
.np-quick summary::-webkit-details-marker{display:none}
.np-quick summary::after{content:"";width:12px;height:12px;flex:none;border-right:2px solid var(--np-berry);border-bottom:2px solid var(--np-berry);transform:rotate(45deg) translateY(-3px);transition:transform .3s cubic-bezier(.16,1,.3,1)}
.np-quick details[open] summary::after{transform:rotate(-135deg) translateY(-3px)}
.np-quick details p{margin:0 0 18px;color:#6E4A63;font-size:15.5px;line-height:1.65}
.np-also{margin-top:28px;font-size:16px;color:#6E4A63}

.np-form-card{background:#fff;border:1px solid var(--np-line);border-radius:32px;padding:clamp(26px,3.6vw,44px);box-shadow:0 30px 60px -40px rgba(59,20,48,.35)}
.np-form-card h2{font-size:clamp(24px,2.4vw,30px);letter-spacing:-.02em;margin:0 0 6px}
.np-form-card>p{margin:0 0 26px;color:#6E4A63;font-size:15.5px}
.np-form{display:grid;gap:20px}
.np-form .np-two{display:grid;grid-template-columns:1fr 1fr;gap:16px}
.np-field label,.np-field legend{display:block;font-weight:600;font-size:15px;margin:0 0 8px;color:var(--np-plum);padding:0}
.np-field fieldset{border:0;margin:0;padding:0;min-width:0}
.np-field input[type=text],.np-field input[type=email],.np-field textarea{width:100%;min-height:52px;padding:13px 16px;border:1.5px solid #EBC3D1;border-radius:16px;background:#FFFBFC;color:var(--np-plum);font:400 16px/1.5 Poppins,sans-serif;transition:border-color .2s,box-shadow .2s,background-color .2s;box-shadow:none}
.np-field textarea{min-height:150px;resize:vertical}
.np-field input::placeholder,.np-field textarea::placeholder{color:#8C6A80}
.np-field input:hover,.np-field textarea:hover{border-color:#DFA2B9}
.np-field input:focus,.np-field textarea:focus{outline:none;border-color:var(--np-berry);background:#fff;box-shadow:0 0 0 4px rgba(200,53,107,.14)}
.np-field.is-bad input,.np-field.is-bad textarea{border-color:#B3261E}
.np-err{display:none;margin:7px 0 0;color:#B3261E;font-size:14px;font-weight:500}
.np-field.is-bad .np-err{display:block}
.np-chips{display:flex;flex-wrap:wrap;gap:8px}
.np-chip{position:relative}
.np-chip input{position:absolute;opacity:0;inset:0;margin:0;cursor:pointer}
.np-chip span{display:inline-flex;align-items:center;min-height:44px;padding:0 16px;border-radius:999px;border:1.5px solid #EBC3D1;background:#fff;font-size:14.5px;font-weight:500;color:var(--np-plum);transition:background-color .2s,border-color .2s,color .2s,transform .2s cubic-bezier(.16,1,.3,1)}
.np-chip:hover span{border-color:var(--np-berry);transform:translateY(-1px)}
.np-chip input:checked+span{background:var(--np-berry);border-color:var(--np-berry);color:#fff}
.np-chip input:focus-visible+span{outline:2px solid var(--np-berry);outline-offset:3px}
.np-hp{position:absolute!important;left:-9999px!important;width:1px;height:1px;overflow:hidden}
.np-form .np-btn{width:100%;min-height:56px;font-size:17px;border:0}
.np-form .np-btn[disabled]{opacity:.7;cursor:progress;transform:none}
.np-form-note{margin:-4px 0 0;text-align:center;font-size:14px;color:#6E4A63}
.np-form-msg{display:none;padding:14px 16px;border-radius:14px;background:#FDECEC;color:#8A1C17;font-size:15px}
.np-form-msg.is-on{display:block}
.np-sent{display:none;text-align:center;padding:30px 0 10px}
.np-sent.is-on{display:block;animation:np-up .7s cubic-bezier(.16,1,.3,1) backwards}
.np-sent__badge{width:76px;height:76px;margin:0 auto 18px;border-radius:26px;background:var(--np-blush);color:var(--np-berry);display:grid;place-items:center}
.np-sent__badge .np-ico{width:36px;height:36px;stroke-width:2.2}
.np-sent h3{font-size:26px;letter-spacing:-.02em;margin:0 0 8px}
.np-sent p{margin:0 auto;max-width:26em;color:#6E4A63}

/* blog header */
.np-blog-head{background:var(--np-soft);padding:clamp(48px,6vw,84px) 0 clamp(36px,4vw,56px)}
.np-blog-head__grid{display:grid;grid-template-columns:1.3fr .7fr;gap:40px;align-items:end}
.np-blog-head .np-h1{font-size:clamp(38px,5vw,64px)}
.np-cats{display:flex;flex-wrap:wrap;gap:10px;margin-top:30px}
.np-cats a{display:inline-flex;align-items:center;min-height:44px;padding:0 18px;border-radius:999px;border:1.5px solid #E9B7C9;background:#fff;color:var(--np-plum)!important;font-weight:500;font-size:15px;text-decoration:none!important;transition:background-color .2s,border-color .2s,color .2s,transform .2s cubic-bezier(.16,1,.3,1)}
.np-cats a:hover{border-color:var(--np-berry);transform:translateY(-1px)}
.np-cats a.is-on{background:var(--np-plum);border-color:var(--np-plum);color:#fff!important}
.np-blog-head__art svg{width:100%;max-width:300px;height:auto;display:block;margin-left:auto}
.np-has-blog-head .ast-archive-description{display:none}
.np-has-blog-head .site-content{background:var(--np-soft)}

/* blog cards (Astra grid) */
.ast-blog-layout-4-grid .ast-article-post{background:transparent!important;padding:0!important;margin-bottom:28px}
.ast-blog-layout-4-grid .ast-article-inner{height:100%}
.ast-blog-layout-4-grid .post-content{position:relative;display:flex;flex-direction:column;height:100%;background:#fff;border:1px solid var(--np-line);border-radius:26px;overflow:hidden;padding:0 0 26px!important;transition:transform .3s cubic-bezier(.16,1,.3,1),box-shadow .3s}
.ast-blog-layout-4-grid .post-content:hover{transform:translateY(-2px);box-shadow:0 22px 44px -28px rgba(59,20,48,.45)}
.ast-blog-layout-4-grid .post-content>.ast-blog-single-element{padding:0 24px;margin:0}
.ast-blog-layout-4-grid .post-content>.post-thumb{order:0;padding:0!important;margin:0 0 22px!important;overflow:hidden}
.ast-blog-layout-4-grid .post-thumb img{display:block;width:100%;aspect-ratio:1200/630;object-fit:cover;border-radius:0!important;transition:transform .6s cubic-bezier(.16,1,.3,1)}
.ast-blog-layout-4-grid .post-content:hover .post-thumb img{transform:scale(1.03)}
.ast-blog-layout-4-grid .entry-title{order:1;font-size:20px!important;line-height:1.3!important;letter-spacing:-.015em;margin:0 0 10px!important}
.ast-blog-layout-4-grid .entry-title a{color:var(--np-plum)!important;text-decoration:none}
.ast-blog-layout-4-grid .entry-title a::after{content:"";position:absolute;inset:0;z-index:1}
.ast-blog-layout-4-grid .ast-excerpt-container{order:2;color:#6E4A63;font-size:15px;line-height:1.6}
.ast-blog-layout-4-grid .ast-excerpt-container p{margin:0;display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden}
.ast-blog-layout-4-grid .ast-taxonomy-container{order:3;margin-top:auto!important;padding-top:18px!important;position:relative;z-index:2;font-size:13.5px;font-weight:600}
.ast-blog-layout-4-grid .ast-taxonomy-container a{color:var(--np-berry)!important;text-decoration:none}
.ast-blog-layout-4-grid .ast-blog-meta-container{order:4;font-size:13.5px;color:#8C6A80}
.ast-blog-layout-4-grid .ast-blog-meta-container .posted-by{display:none}
.ast-blog-layout-4-grid .ast-blog-meta-container .entry-meta{margin:0;color:#8C6A80}
.ast-blog-layout-4-grid .entry-content:empty{display:none}

/* single post */
.single-post .site-content{background:var(--np-soft)}
.single-post .ast-article-single{background:transparent!important;padding:0!important}
.single-post .entry-header{max-width:780px;margin:clamp(24px,4vw,48px) auto 0!important;text-align:center}
.single-post .entry-title{font-size:clamp(34px,4.6vw,56px)!important;line-height:1.08!important;letter-spacing:-.035em;text-wrap:balance}
.single-post .entry-header .entry-meta{margin-top:18px;color:#6E4A63;font-size:15px}
.single-post .entry-header .entry-meta a{color:var(--np-berry)!important;text-decoration:none}
.np-feature{max-width:1040px;margin:36px auto 0}
.np-feature img{display:block;width:100%;height:auto;border-radius:32px;box-shadow:0 30px 60px -42px rgba(59,20,48,.5)}
.single-post .entry-content{max-width:760px;margin:44px auto 0!important;background:#fff;border:1px solid var(--np-line);border-radius:32px;padding:clamp(26px,5vw,64px)!important;font-size:18px;line-height:1.78;color:#3B1430}
.single-post .entry-content>p:first-child{font-size:20px;line-height:1.65;color:var(--np-plum)}
.single-post .entry-content h2{font-size:clamp(26px,2.8vw,32px)!important;line-height:1.2;letter-spacing:-.025em;margin:1.9em 0 .6em!important}
.single-post .entry-content h3{display:flex;align-items:center;gap:12px;font-size:21px!important;color:var(--np-plum)!important;margin:1.6em 0 .4em!important;letter-spacing:-.01em}
.single-post .entry-content h3::before{content:"";width:11px;height:16px;flex:none;border-radius:50% 50% 40% 40%/60% 60% 40% 40%;background:var(--np-berry)}
.single-post .entry-content ul,.single-post .entry-content ol{padding-left:1.2em;margin:0 0 1.4em}
.single-post .entry-content li{margin:.45em 0;padding-left:.3em}
.single-post .entry-content li::marker{color:var(--np-berry);font-weight:600}
.single-post .entry-content strong{color:var(--np-plum);font-weight:600}
.single-post .entry-content a{color:var(--np-berry)!important;text-decoration:underline;text-decoration-thickness:1.5px;text-underline-offset:4px}
.single-post .entry-content a:hover{color:var(--np-plum)!important}

/* end-of-post call to action */
.np-cta{margin:56px 0 0;display:grid;grid-template-columns:1fr 150px;gap:24px;align-items:center;background:var(--np-blush);border-radius:28px;padding:clamp(24px,4vw,40px)}
.single-post .entry-content .np-cta h2{margin:0 0 8px!important;font-size:26px!important}
.np-cta p{margin:0 0 20px;font-size:16px;line-height:1.6;color:#5E3A54}
.single-post .entry-content .np-cta .np-btn{color:#fff!important;text-decoration:none!important}
.np-cta svg{width:100%;height:auto;display:block}

/* related posts */
.np-related{max-width:1040px;margin:64px auto 0;padding-bottom:24px}
.np-related h2{font-size:clamp(26px,2.8vw,34px);letter-spacing:-.025em;margin:0 0 24px;text-align:center}
.np-related__grid{display:grid;grid-template-columns:repeat(2,1fr);gap:24px}
.np-rcard{position:relative;display:flex;flex-direction:column;background:#fff;border:1px solid var(--np-line);border-radius:26px;overflow:hidden;color:var(--np-plum)!important;text-decoration:none!important;transition:transform .3s cubic-bezier(.16,1,.3,1),box-shadow .3s}
.np-rcard:hover{transform:translateY(-2px);box-shadow:0 22px 44px -28px rgba(59,20,48,.45)}
.np-rcard__img{overflow:hidden}
.np-rcard img{display:block;width:100%;aspect-ratio:1200/630;object-fit:cover;transition:transform .6s cubic-bezier(.16,1,.3,1)}
.np-rcard:hover img{transform:scale(1.03)}
.np-rcard h3{font-size:19px;line-height:1.3;letter-spacing:-.015em;padding:20px 22px 24px;margin:0;font-weight:600;color:var(--np-plum)}

/* responsive */
@media(max-width:921px){
 .np-hero__grid,.np-story,.np-contact,.np-blog-head__grid{grid-template-columns:1fr}
 .np-art{max-width:520px;width:100%;margin:0 auto}
 .np-band__grid{grid-template-columns:1fr}
 .np-blog-head__art{display:none}
}
@media(max-width:600px){
 .np-wrap{padding:0 20px}
 .np-row{grid-template-columns:52px 1fr;gap:16px;padding:24px 4px;align-items:start}
 .np-row__ico{width:48px;height:48px;border-radius:15px}
 .np-row__go{display:none}
 .np-form .np-two{grid-template-columns:1fr}
 .np-actions .np-btn{width:100%}
 .np-cta{grid-template-columns:1fr}
 .np-cta svg{max-width:140px}
 .np-related__grid{grid-template-columns:1fr}
 .single-post .entry-content{border-radius:24px;font-size:17px}
}
@media(prefers-reduced-motion:reduce){
 .np-enter>*,.np-fan .np-nail,.np-sent.is-on{animation:none!important}
 .np-btn,.np-row,.np-row__ico,.np-row__go,.np-rcard,.np-rcard img,.ast-blog-layout-4-grid .post-content,.ast-blog-layout-4-grid .post-thumb img,.np-chip span,.np-cats a{transition:none!important}
}

/* win over Astra's .entry-content defaults */
.np-page .np-h1{font-size:clamp(40px,5.6vw,72px);line-height:1.04;margin:0}
.np-page.np-blog-head .np-h1{font-size:clamp(38px,5vw,64px)}
.np-page .np-h2{font-size:clamp(30px,3.6vw,46px);line-height:1.1;margin:0}
.np-page p.np-lede{margin:22px 0 0}
.np-page.np-close p.np-lede,.np-page .np-close p.np-lede{margin:22px auto 0}
.np-page .np-story p{margin:0 0 20px}
.np-page .np-story p.np-quote{margin:8px 0 28px}
.np-page ul.np-rows{margin:44px 0 0;padding:0}
.np-page .np-rows li{margin:0}
.np-page .np-row h3{margin:0;font-size:clamp(20px,2vw,26px)}
.np-page .np-row p{margin:6px 0 0}
.np-page .np-band p{margin:14px 0 0}
.np-page .np-quick h2{font-size:20px;line-height:1.3;margin:0 0 14px}
.np-page .np-quick details p{margin:0 0 18px}
.np-page p.np-also{margin:28px 0 0}
.np-page .np-form-card h2{font-size:clamp(24px,2.4vw,30px);line-height:1.2;margin:0 0 6px}
.np-page .np-form p{margin:0}
.np-page .np-form .np-err{margin:7px 0 0}
.np-page .np-form p.np-form-note{margin:-4px 0 0}
.np-page .np-sent h3{font-size:26px;margin:0 0 8px}
.np-page .np-sent p{margin:0 auto}
.single-post .entry-content .np-cta p{margin:0 0 20px}

/* blog cards: remove Astra's outer box and image offsets */
.ast-blog-layout-4-grid .ast-article-post .ast-article-inner,.ast-separate-container .ast-blog-layout-4-grid .ast-article-post{background:transparent!important;padding:0!important;box-shadow:none!important;border:0!important}
.ast-blog-layout-4-grid .post-thumb .post-thumb-img-content,.ast-blog-layout-4-grid .post-thumb a{display:block;margin:0!important;padding:0!important}
.ast-blog-layout-4-grid .post-thumb img{margin:0!important;width:100%!important;max-width:100%!important;height:auto}
.ast-blog-layout-4-grid .ast-blog-meta-container .entry-meta{font-size:0}
.ast-blog-layout-4-grid .ast-blog-meta-container .posted-on{font-size:13.5px}
.ast-blog-layout-4-grid .ast-blog-meta-container .posted-on,.ast-blog-layout-4-grid .ast-blog-meta-container .posted-on *{color:#8C6A80!important}

/* single post: cover image on top of the reading card */
.single-post .entry-content{overflow:hidden}
.single-post .entry-content>.np-feature{margin:calc(-1 * clamp(26px,5vw,64px)) calc(-1 * clamp(26px,5vw,64px)) clamp(28px,4vw,44px)!important;max-width:none}
.single-post .entry-content>.np-feature img{border-radius:0;box-shadow:none;width:100%}
.single-post .post-navigation,.single-post .navigation.post-navigation{display:none!important}
.np-cta{grid-template-columns:1fr 190px}

/* footer */
.site-footer,.site-footer .site-above-footer-wrap,.site-footer .site-primary-footer-wrap,.site-footer .site-below-footer-wrap{background:var(--np-plum)!important;border:0!important}
.site-footer .ast-footer-copyright,.site-footer .ast-footer-copyright p{color:#EBD3DF!important;font-size:14.5px}
.site-footer .site-below-footer-wrap{padding:26px 0}

/* blog grid spacing + heading colour */
.ast-blog-layout-4-grid .ast-row{display:grid!important;grid-template-columns:repeat(3,minmax(0,1fr));gap:28px;margin:0!important}
.ast-blog-layout-4-grid .ast-row::before,.ast-blog-layout-4-grid .ast-row::after{display:none!important}
.ast-blog-layout-4-grid .ast-row>.ast-article-post{width:auto!important;max-width:none!important;margin:0!important;float:none!important}
@media(max-width:921px){.ast-blog-layout-4-grid .ast-row{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:600px){.ast-blog-layout-4-grid .ast-row{grid-template-columns:1fr}}
.single-post .entry-content h2,.single-post .entry-title,.np-page h2,.np-page h3{color:var(--np-plum)!important}
.np-band .np-h2{color:#fff!important}
.np-h2 em,.np-h1 em{margin-left:.06em}

/* line blog grid and posts up with the header edges */
.np-has-blog-head .site-content>.ast-container{max-width:1160px!important;padding-left:28px!important;padding-right:28px!important}
@media(max-width:600px){
 .np-has-blog-head .site-content>.ast-container,.single-post .site-content>.ast-container{padding-left:20px!important;padding-right:20px!important}
}
.np-form[hidden]{display:none!important}

</style>
<?php }, 6 );

/* full-width, title-less layout for the designed pages */
add_filter( 'body_class', function ( $c ) {
	if ( is_page( array( 'about', 'contact' ) ) ) { $c[] = 'np-designed'; }
	if ( is_home() || is_category() ) { $c[] = 'np-has-blog-head'; }
	return $c;
} );

/* blog + category header */
add_action( 'astra_header_after', function () {
	if ( ! ( is_home() || is_category() ) ) { return; }
	$cats  = get_categories( array( 'hide_empty' => true ) );
	$blog  = get_permalink( get_option( 'page_for_posts' ) );
	$title = is_category() ? esc_html( single_cat_title( '', false ) ) . ' <em>ideas</em>' : 'Nail ideas <em>&amp; guides</em>';
	$lede  = is_category() && category_description() ? wp_strip_all_tags( category_description() ) : 'Seasonal nail ideas, easy designs and simple guides. Find a look you love, then try it on your own hand.';
	?>
<section class="np-page np-blog-head"><div class="np-wrap np-blog-head__grid">
 <div class="np-enter">
  <h1 class="np-h1"><?php echo $title; ?></h1>
  <p class="np-lede"><?php echo esc_html( $lede ); ?></p>
  <nav class="np-cats" aria-label="Blog categories">
   <a href="<?php echo esc_url( $blog ); ?>"<?php echo is_home() ? ' class="is-on" aria-current="page"' : ''; ?>>All posts</a>
   <?php foreach ( $cats as $cat ) : if ( 'uncategorized' === $cat->slug ) { continue; } ?>
   <a href="<?php echo esc_url( get_category_link( $cat ) ); ?>"<?php echo is_category( $cat->term_id ) ? ' class="is-on" aria-current="page"' : ''; ?>><?php echo esc_html( $cat->name ); ?></a>
   <?php endforeach; ?>
  </nav>
 </div>
 <div class="np-blog-head__art"><svg class="np-fan" viewBox="0 0 480 420" role="img" aria-label="A fan of nail swatches: berry, French tip, pearl chrome, pixel heart, gold glitter, milky pink and red"><defs><clipPath id="fbc"><path d="M35 0C56 0 66 26 66 58L66 118Q66 128 56 128L14 128Q4 128 4 118L4 58C4 26 14 0 35 0Z"/></clipPath>
<linearGradient id="fbp" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#FFFFFF"/><stop offset=".55" stop-color="#F6DCE4"/><stop offset="1" stop-color="#E6BCCB"/></linearGradient></defs><g class="np-nail" style="--a:-40.0deg;--i:0"><g transform="translate(205 92)"><rect x="31" y="128" width="8" height="172" rx="4" fill="#E9B7C9"/><g clip-path="url(#fbc)"><rect width="70" height="130" fill="#C8356B"/><path d="M14 30Q16 14 26 8" stroke="#fff" stroke-opacity=".55" stroke-width="5" stroke-linecap="round" fill="none"/></g><path d="M35 0C56 0 66 26 66 58L66 118Q66 128 56 128L14 128Q4 128 4 118L4 58C4 26 14 0 35 0Z" fill="none" stroke="#3B1430" stroke-opacity=".08" stroke-width="2"/></g></g><g class="np-nail" style="--a:-20.0deg;--i:1"><g transform="translate(205 92)"><rect x="31" y="128" width="8" height="172" rx="4" fill="#E9B7C9"/><g clip-path="url(#fbc)"><rect width="70" height="130" fill="#F2D3C4"/><path d="M0 0H70V30Q35 44 0 30Z" fill="#FFFFFF"/><path d="M14 30Q16 14 26 8" stroke="#fff" stroke-opacity=".55" stroke-width="5" stroke-linecap="round" fill="none"/></g><path d="M35 0C56 0 66 26 66 58L66 118Q66 128 56 128L14 128Q4 128 4 118L4 58C4 26 14 0 35 0Z" fill="none" stroke="#3B1430" stroke-opacity=".08" stroke-width="2"/></g></g><g class="np-nail" style="--a:0.0deg;--i:2"><g transform="translate(205 92)"><rect x="31" y="128" width="8" height="172" rx="4" fill="#E9B7C9"/><g clip-path="url(#fbc)"><rect width="70" height="130" fill="url(#fbp)"/><path d="M14 30Q16 14 26 8" stroke="#fff" stroke-opacity=".55" stroke-width="5" stroke-linecap="round" fill="none"/></g><path d="M35 0C56 0 66 26 66 58L66 118Q66 128 56 128L14 128Q4 128 4 118L4 58C4 26 14 0 35 0Z" fill="none" stroke="#3B1430" stroke-opacity=".08" stroke-width="2"/></g></g><g class="np-nail" style="--a:20.0deg;--i:3"><g transform="translate(205 92)"><rect x="31" y="128" width="8" height="172" rx="4" fill="#E9B7C9"/><g clip-path="url(#fbc)"><rect width="70" height="130" fill="#3B1430"/><rect x="20" y="48" width="6" height="6" fill="#F9D3DF"/><rect x="26" y="48" width="6" height="6" fill="#F9D3DF"/><rect x="38" y="48" width="6" height="6" fill="#F9D3DF"/><rect x="44" y="48" width="6" height="6" fill="#F9D3DF"/><rect x="14" y="54" width="6" height="6" fill="#F9D3DF"/><rect x="20" y="54" width="6" height="6" fill="#F9D3DF"/><rect x="26" y="54" width="6" height="6" fill="#F9D3DF"/><rect x="32" y="54" width="6" height="6" fill="#F9D3DF"/><rect x="38" y="54" width="6" height="6" fill="#F9D3DF"/><rect x="44" y="54" width="6" height="6" fill="#F9D3DF"/><rect x="50" y="54" width="6" height="6" fill="#F9D3DF"/><rect x="14" y="60" width="6" height="6" fill="#F9D3DF"/><rect x="20" y="60" width="6" height="6" fill="#F9D3DF"/><rect x="26" y="60" width="6" height="6" fill="#F9D3DF"/><rect x="32" y="60" width="6" height="6" fill="#F9D3DF"/><rect x="38" y="60" width="6" height="6" fill="#F9D3DF"/><rect x="44" y="60" width="6" height="6" fill="#F9D3DF"/><rect x="50" y="60" width="6" height="6" fill="#F9D3DF"/><rect x="20" y="66" width="6" height="6" fill="#F9D3DF"/><rect x="26" y="66" width="6" height="6" fill="#F9D3DF"/><rect x="32" y="66" width="6" height="6" fill="#F9D3DF"/><rect x="38" y="66" width="6" height="6" fill="#F9D3DF"/><rect x="44" y="66" width="6" height="6" fill="#F9D3DF"/><rect x="26" y="72" width="6" height="6" fill="#F9D3DF"/><rect x="32" y="72" width="6" height="6" fill="#F9D3DF"/><rect x="38" y="72" width="6" height="6" fill="#F9D3DF"/><rect x="32" y="78" width="6" height="6" fill="#F9D3DF"/><path d="M14 30Q16 14 26 8" stroke="#fff" stroke-opacity=".55" stroke-width="5" stroke-linecap="round" fill="none"/></g><path d="M35 0C56 0 66 26 66 58L66 118Q66 128 56 128L14 128Q4 128 4 118L4 58C4 26 14 0 35 0Z" fill="none" stroke="#3B1430" stroke-opacity=".08" stroke-width="2"/></g></g><g class="np-nail" style="--a:40.0deg;--i:4"><g transform="translate(205 92)"><rect x="31" y="128" width="8" height="172" rx="4" fill="#E9B7C9"/><g clip-path="url(#fbc)"><rect width="70" height="130" fill="#4A1A3C"/><circle cx="24.1" cy="22.4" r="2.2" fill="#E8C26A" opacity="0.7"/><circle cx="8.5" cy="69.4" r="1.6" fill="#E8C26A" opacity="1"/><circle cx="7.6" cy="65.9" r="1.2" fill="#E8C26A" opacity="0.7"/><circle cx="30.9" cy="12.5" r="1.2" fill="#E8C26A" opacity="1"/><circle cx="30.3" cy="104.9" r="1.2" fill="#E8C26A" opacity="0.7"/><circle cx="43.1" cy="75.1" r="1.2" fill="#E8C26A" opacity="1"/><circle cx="40.3" cy="10.0" r="1.2" fill="#E8C26A" opacity="0.7"/><circle cx="38.5" cy="20.2" r="1.6" fill="#E8C26A" opacity="0.7"/><circle cx="37.5" cy="73.7" r="2.2" fill="#E8C26A" opacity="1"/><circle cx="15.2" cy="75.0" r="2.2" fill="#E8C26A" opacity="0.7"/><circle cx="27.1" cy="70.8" r="1.2" fill="#E8C26A" opacity="1"/><circle cx="7.7" cy="29.1" r="2.2" fill="#E8C26A" opacity="1"/><circle cx="30.5" cy="42.3" r="2.2" fill="#E8C26A" opacity="0.85"/><circle cx="26.4" cy="34.3" r="1.2" fill="#E8C26A" opacity="1"/><circle cx="52.3" cy="14.0" r="1.6" fill="#E8C26A" opacity="1"/><circle cx="34.7" cy="45.9" r="1.6" fill="#E8C26A" opacity="0.85"/><circle cx="41.8" cy="12.9" r="2.2" fill="#E8C26A" opacity="0.85"/><circle cx="14.2" cy="45.7" r="1.6" fill="#E8C26A" opacity="0.85"/><circle cx="6.4" cy="85.5" r="2.2" fill="#E8C26A" opacity="1"/><circle cx="52.9" cy="103.8" r="1.6" fill="#E8C26A" opacity="1"/><circle cx="25.7" cy="64.6" r="1.6" fill="#E8C26A" opacity="0.7"/><circle cx="56.1" cy="119.3" r="1.6" fill="#E8C26A" opacity="1"/><circle cx="45.2" cy="11.4" r="2.2" fill="#E8C26A" opacity="0.85"/><circle cx="44.1" cy="125.2" r="1.6" fill="#E8C26A" opacity="0.85"/><circle cx="48.4" cy="112.2" r="1.6" fill="#E8C26A" opacity="0.7"/><circle cx="62.3" cy="47.4" r="2.2" fill="#E8C26A" opacity="0.7"/><circle cx="34.6" cy="30.6" r="1.6" fill="#E8C26A" opacity="0.7"/><circle cx="49.8" cy="52.5" r="1.6" fill="#E8C26A" opacity="0.7"/><circle cx="14.3" cy="53.0" r="1.6" fill="#E8C26A" opacity="0.7"/><circle cx="54.8" cy="109.4" r="1.6" fill="#E8C26A" opacity="1"/><circle cx="29.7" cy="47.8" r="1.6" fill="#E8C26A" opacity="0.7"/><circle cx="13.4" cy="25.5" r="1.2" fill="#E8C26A" opacity="1"/><circle cx="18.5" cy="63.2" r="2.2" fill="#E8C26A" opacity="0.7"/><circle cx="20.3" cy="4.5" r="1.6" fill="#E8C26A" opacity="1"/><circle cx="26.9" cy="73.1" r="1.2" fill="#E8C26A" opacity="1"/><circle cx="57.3" cy="119.9" r="2.2" fill="#E8C26A" opacity="1"/><circle cx="49.9" cy="59.7" r="2.2" fill="#E8C26A" opacity="1"/><circle cx="28.3" cy="52.7" r="1.2" fill="#E8C26A" opacity="0.85"/><circle cx="43.3" cy="11.6" r="1.2" fill="#E8C26A" opacity="0.7"/><circle cx="31.3" cy="17.4" r="2.2" fill="#E8C26A" opacity="0.7"/><circle cx="10.3" cy="73.1" r="2.2" fill="#E8C26A" opacity="0.7"/><circle cx="62.8" cy="78.9" r="1.2" fill="#E8C26A" opacity="0.7"/><circle cx="42.1" cy="22.1" r="1.6" fill="#E8C26A" opacity="0.85"/><circle cx="41.3" cy="61.8" r="1.2" fill="#E8C26A" opacity="0.85"/><circle cx="65.6" cy="60.9" r="1.6" fill="#E8C26A" opacity="0.85"/><circle cx="9.3" cy="16.5" r="1.6" fill="#E8C26A" opacity="1"/><path d="M14 30Q16 14 26 8" stroke="#fff" stroke-opacity=".55" stroke-width="5" stroke-linecap="round" fill="none"/></g><path d="M35 0C56 0 66 26 66 58L66 118Q66 128 56 128L14 128Q4 128 4 118L4 58C4 26 14 0 35 0Z" fill="none" stroke="#3B1430" stroke-opacity=".08" stroke-width="2"/></g></g><circle cx="240" cy="392" r="14" fill="#C8356B"/><circle cx="240" cy="392" r="5" fill="#F9D3DF"/></svg></div>
</div></section>
	<?php
} );

/* show the featured image under the post title */
add_action( 'astra_entry_content_before', function () {
	if ( ! is_singular( 'post' ) || ! has_post_thumbnail() ) { return; }
	echo '<figure class="np-feature">' . get_the_post_thumbnail( null, 'full', array( 'loading' => 'eager', 'fetchpriority' => 'high' ) ) . '</figure>';
} );

/* call to action at the end of every post */
add_filter( 'the_content', function ( $content ) {
	if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() ) { return $content; }
	$cta = '<aside class="np-cta"><div><h2>Try these nails on your own hand</h2><p>Upload a photo and test colours, shapes and lengths in seconds. It\'s free, and your photo stays on your phone.</p><a class="np-btn np-btn--main" href="/">Open the nail try-on <svg class="np-ico" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg></a></div><div><svg class="np-fan" viewBox="0 0 480 420" role="img" aria-label="A fan of nail swatches: berry, French tip, pearl chrome, pixel heart, gold glitter, milky pink and red"><defs><clipPath id="fcc"><path d="M35 0C56 0 66 26 66 58L66 118Q66 128 56 128L14 128Q4 128 4 118L4 58C4 26 14 0 35 0Z"/></clipPath>
<linearGradient id="fcp" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#FFFFFF"/><stop offset=".55" stop-color="#F6DCE4"/><stop offset="1" stop-color="#E6BCCB"/></linearGradient></defs><g class="np-nail" style="--a:-24.0deg;--i:0"><g transform="translate(205 92)"><rect x="31" y="128" width="8" height="172" rx="4" fill="#E9B7C9"/><g clip-path="url(#fcc)"><rect width="70" height="130" fill="#C8356B"/><path d="M14 30Q16 14 26 8" stroke="#fff" stroke-opacity=".55" stroke-width="5" stroke-linecap="round" fill="none"/></g><path d="M35 0C56 0 66 26 66 58L66 118Q66 128 56 128L14 128Q4 128 4 118L4 58C4 26 14 0 35 0Z" fill="none" stroke="#3B1430" stroke-opacity=".08" stroke-width="2"/></g></g><g class="np-nail" style="--a:0.0deg;--i:1"><g transform="translate(205 92)"><rect x="31" y="128" width="8" height="172" rx="4" fill="#E9B7C9"/><g clip-path="url(#fcc)"><rect width="70" height="130" fill="#F2D3C4"/><path d="M0 0H70V30Q35 44 0 30Z" fill="#FFFFFF"/><path d="M14 30Q16 14 26 8" stroke="#fff" stroke-opacity=".55" stroke-width="5" stroke-linecap="round" fill="none"/></g><path d="M35 0C56 0 66 26 66 58L66 118Q66 128 56 128L14 128Q4 128 4 118L4 58C4 26 14 0 35 0Z" fill="none" stroke="#3B1430" stroke-opacity=".08" stroke-width="2"/></g></g><g class="np-nail" style="--a:24.0deg;--i:2"><g transform="translate(205 92)"><rect x="31" y="128" width="8" height="172" rx="4" fill="#E9B7C9"/><g clip-path="url(#fcc)"><rect width="70" height="130" fill="url(#fcp)"/><path d="M14 30Q16 14 26 8" stroke="#fff" stroke-opacity=".55" stroke-width="5" stroke-linecap="round" fill="none"/></g><path d="M35 0C56 0 66 26 66 58L66 118Q66 128 56 128L14 128Q4 128 4 118L4 58C4 26 14 0 35 0Z" fill="none" stroke="#3B1430" stroke-opacity=".08" stroke-width="2"/></g></g><circle cx="240" cy="392" r="14" fill="#C8356B"/><circle cx="240" cy="392" r="5" fill="#F9D3DF"/></svg></div></aside>';
	return $content . $cta;
}, 20 );

/* related posts after the article */
add_action( 'astra_entry_after', function () {
	if ( ! is_singular( 'post' ) ) { return; }
	$q = new WP_Query( array( 'post_type' => 'post', 'posts_per_page' => 2, 'post__not_in' => array( get_the_ID() ), 'ignore_sticky_posts' => true, 'no_found_rows' => true ) );
	if ( ! $q->have_posts() ) { return; }
	echo '<section class="np-page np-related"><h2>More nail ideas</h2><div class="np-related__grid">';
	while ( $q->have_posts() ) { $q->the_post();
		echo '<a class="np-rcard" href="' . esc_url( get_permalink() ) . '"><span class="np-rcard__img">' . get_the_post_thumbnail( null, 'large', array( 'loading' => 'lazy' ) ) . '</span><h3>' . esc_html( get_the_title() ) . '</h3></a>';
	}
	wp_reset_postdata();
	echo '</div></section>';
} );

/* contact form: browser side */
add_action( 'wp_footer', function () {
	if ( ! is_page( 'contact' ) ) { return; } ?>
<script>
(function(){
 var f=document.getElementById('np-contact');if(!f)return;
 f.np_t.value=Date.now();
 var btn=f.querySelector('button[type=submit]'),msg=f.querySelector('.np-form-msg'),sent=document.querySelector('.np-sent'),label=btn.innerHTML;
 function bad(name,on){var el=f.querySelector('[data-f="'+name+'"]');if(el){el.classList.toggle('is-bad',on);var i=el.querySelector('input,textarea');if(i)i.setAttribute('aria-invalid',on?'true':'false')}}
 function check(){var ok=true,v;
  v=f.np_name.value.trim();bad('np_name',!v);ok=ok&&!!v;
  v=f.np_email.value.trim();var e=/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v);bad('np_email',!e);ok=ok&&e;
  v=f.np_message.value.trim();bad('np_message',v.length<10);ok=ok&&v.length>=10;return ok}
 f.addEventListener('input',function(e){var p=e.target.closest('.np-field');if(p&&p.classList.contains('is-bad'))check()});
 f.addEventListener('submit',function(e){e.preventDefault();msg.classList.remove('is-on');
  if(!check()){var first=f.querySelector('.is-bad input,.is-bad textarea');if(first)first.focus();return}
  btn.disabled=true;btn.textContent='Sending…';
  fetch(f.getAttribute('action'),{method:'POST',body:new FormData(f),credentials:'same-origin'}).then(function(r){return r.json()}).then(function(r){
   if(r&&r.success){f.hidden=true;sent.classList.add('is-on');sent.focus();return}
   var d=r&&r.data||{};(d.fields||[]).forEach(function(n){bad(n,true)});
   msg.textContent=d.message||'Sorry, your message could not be sent. Please try again in a minute.';msg.classList.add('is-on');
  }).catch(function(){msg.textContent='Sorry, your message could not be sent. Check your connection and try again.';msg.classList.add('is-on')})
  .then(function(){btn.disabled=false;btn.innerHTML=label});
 });
})();
</script>
<?php } );

/* contact form: server side */
function np_contact_handle() {
	$f = wp_unslash( $_POST );
	if ( ! empty( $f['np_website'] ) ) { wp_send_json_success(); } /* bot filled the hidden field */
	$t = isset( $f['np_t'] ) ? (int) ( $f['np_t'] / 1000 ) : 0;
	if ( ! $t || ( time() - $t ) < 3 ) { wp_send_json_success(); } /* sent too fast: a bot */

	$name    = trim( preg_replace( '/[\r\n<>"]+/', ' ', sanitize_text_field( $f['np_name'] ?? '' ) ) );
	$email   = sanitize_email( $f['np_email'] ?? '' );
	$topics  = array( 'Question about the try-on', 'Nail design request', 'Brand collaboration', 'Something else' );
	$topic   = in_array( $f['np_topic'] ?? '', $topics, true ) ? $f['np_topic'] : 'Something else';
	$message = sanitize_textarea_field( $f['np_message'] ?? '' );

	$bad = array();
	if ( '' === $name ) { $bad[] = 'np_name'; }
	if ( ! is_email( $email ) ) { $bad[] = 'np_email'; }
	if ( strlen( $message ) < 10 ) { $bad[] = 'np_message'; }
	if ( $bad ) { wp_send_json_error( array( 'fields' => $bad, 'message' => 'Please check the highlighted fields.' ), 400 ); }

	$key   = 'np_contact_' . md5( $_SERVER['REMOTE_ADDR'] ?? '' );
	$count = (int) get_transient( $key );
	if ( $count >= 5 ) { wp_send_json_error( array( 'message' => 'You have sent a few messages already. Please try again in an hour.' ), 429 ); }
	set_transient( $key, $count + 1, HOUR_IN_SECONDS );

	$subject = '[Nailpixa] ' . $topic . ' from ' . $name;
	$body    = "New message from the Nailpixa contact form\n\nName: {$name}\nEmail: {$email}\nTopic: {$topic}\n\n{$message}\n\n--\nReply to this email to answer {$name} directly.";
	$headers = array( 'Content-Type: text/plain; charset=UTF-8', 'From: Nailpixa <wordpress@nailpixa.com>', 'Reply-To: ' . $name . ' <' . $email . '>' );

	if ( wp_mail( NP_CONTACT_TO, $subject, $body, $headers ) ) { wp_send_json_success(); }
	wp_send_json_error( array( 'message' => 'Sorry, your message could not be sent right now. Please try again later.' ), 500 );
}
add_action( 'wp_ajax_np_contact', 'np_contact_handle' );
add_action( 'wp_ajax_nopriv_np_contact', 'np_contact_handle' );
