"""Builds the About/Contact page blocks and the 'Nailpixa pages & contact form' Code Snippet."""
import json, pathlib

ROOT = pathlib.Path(__file__).parent
CSS = (ROOT / "tool" / "pages.css").read_text(encoding="utf-8")

# ---------- icons (Lucide, ISC licence) ----------
ICONS = {
    "hand": '<path d="M18 11V6a2 2 0 0 0-4 0v1"/><path d="M14 10V4a2 2 0 0 0-4 0v2"/><path d="M10 10.5V6a2 2 0 0 0-4 0v8"/><path d="M18 8a2 2 0 1 1 4 0v6a8 8 0 0 1-8 8h-2c-2.8 0-4.5-.86-6-2.34l-3.6-3.6a2 2 0 0 1 2.83-2.82L7 15"/>',
    "sparkles": '<path d="M9.94 15.5A2 2 0 0 0 8.5 14.06l-6.14-1.58a.5.5 0 0 1 0-.96L8.5 9.94A2 2 0 0 0 9.94 8.5l1.58-6.14a.5.5 0 0 1 .96 0L14.06 8.5a2 2 0 0 0 1.44 1.44l6.14 1.58a.5.5 0 0 1 0 .96L15.5 14.06a2 2 0 0 0-1.44 1.44l-1.58 6.14a.5.5 0 0 1-.96 0z"/>',
    "download": '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="m7 10 5 5 5-5"/><path d="M12 15V3"/>',
    "lock": '<rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>',
    "arrow": '<path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>',
    "check": '<path d="M20 6 9 17l-5-5"/>',
    "send": '<path d="m22 2-7 20-4-9-9-4z"/><path d="M22 2 11 13"/>',
}
def ico(name, cls="np-ico"):
    return f'<svg class="{cls}" viewBox="0 0 24 24" aria-hidden="true">{ICONS[name]}</svg>'

# ---------- nail fan art ----------
NAIL = "M35 0C56 0 66 26 66 58L66 118Q66 128 56 128L14 128Q4 128 4 118L4 58C4 26 14 0 35 0Z"
def fan(uid, n=7, spread=16):
    designs = ["berry", "french", "pearl", "pixel", "glitter", "milky", "red"][:n]
    defs = f'''<defs><clipPath id="{uid}c"><path d="{NAIL}"/></clipPath>
<linearGradient id="{uid}p" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#FFFFFF"/><stop offset=".55" stop-color="#F6DCE4"/><stop offset="1" stop-color="#E6BCCB"/></linearGradient></defs>'''
    out = []
    mid = (n - 1) / 2
    for i, d in enumerate(designs):
        a = (i - mid) * spread
        body = ""
        if d == "berry": body = '<rect width="70" height="130" fill="#C8356B"/>'
        elif d == "red": body = '<rect width="70" height="130" fill="#B3122E"/>'
        elif d == "milky": body = '<rect width="70" height="130" fill="#F7D6DF"/>'
        elif d == "french": body = '<rect width="70" height="130" fill="#F2D3C4"/><path d="M0 0H70V30Q35 44 0 30Z" fill="#FFFFFF"/>'
        elif d == "pearl": body = f'<rect width="70" height="130" fill="url(#{uid}p)"/>'
        elif d == "pixel":
            px = [(1,0),(2,0),(4,0),(5,0),(0,1),(1,1),(2,1),(3,1),(4,1),(5,1),(6,1),(0,2),(1,2),(2,2),(3,2),(4,2),(5,2),(6,2),(1,3),(2,3),(3,3),(4,3),(5,3),(2,4),(3,4),(4,4),(3,5)]
            body = '<rect width="70" height="130" fill="#3B1430"/>' + "".join(f'<rect x="{14+x*6}" y="{48+y*6}" width="6" height="6" fill="#F9D3DF"/>' for x, y in px)
        elif d == "glitter":
            import random
            r = random.Random(7)
            dots = "".join(f'<circle cx="{r.uniform(4,66):.1f}" cy="{r.uniform(4,126):.1f}" r="{r.choice([1.2,1.6,2.2])}" fill="#E8C26A" opacity="{r.choice([.7,.85,1])}"/>' for _ in range(46))
            body = '<rect width="70" height="130" fill="#4A1A3C"/>' + dots
        out.append(f'<g class="np-nail" style="--a:{a}deg;--i:{i}"><g transform="translate(205 92)"><rect x="31" y="128" width="8" height="172" rx="4" fill="#E9B7C9"/><g clip-path="url(#{uid}c)">{body}<path d="M14 30Q16 14 26 8" stroke="#fff" stroke-opacity=".55" stroke-width="5" stroke-linecap="round" fill="none"/></g><path d="{NAIL}" fill="none" stroke="#3B1430" stroke-opacity=".08" stroke-width="2"/></g></g>')
    return (f'<svg class="np-fan" viewBox="0 0 480 420" role="img" aria-label="A fan of nail swatches: berry, French tip, pearl chrome, pixel heart, gold glitter, milky pink and red">'
            f'{defs}{"".join(out)}<circle cx="240" cy="392" r="14" fill="#C8356B"/><circle cx="240" cy="392" r="5" fill="#F9D3DF"/></svg>')

# ---------- About ----------
about = f'''<div class="np-page np-about">
<section class="np-hero"><div class="np-wrap np-hero__grid">
 <div class="np-enter">
  <h1 class="np-h1">See the manicure <em>before</em> you paint it</h1>
  <p class="np-lede">Nailpixa is a free nail try-on and nail ideas site. Snap your hand or feet, try colours, shapes and lengths in seconds, and walk into the salon knowing exactly what you want.</p>
  <div class="np-actions"><a class="np-btn np-btn--main" href="/">Try nails on your hand {ico("arrow")}</a><a class="np-btn np-btn--ghost" href="/blog/">Browse nail ideas</a></div>
 </div>
 <div class="np-art">{fan("fa")}</div>
</div></section>

<section class="np-sec"><div class="np-wrap np-story">
 <h2 class="np-h2">Why we made <em>Nailpixa</em></h2>
 <div>
  <p class="np-quote">A colour that looks perfect on Pinterest can look completely different on your own hands.</p>
  <p>Choosing a new manicure is fun, but it's hard to picture how a colour or shape will look with your skin tone, your nail length and your finger shape. Most of us just guess, and sometimes regret it a week later.</p>
  <p>So we built a simple tool that puts the design on a photo of your real hand or feet. No app, no sign-up, no waiting. Pick a look you love, save it, and show it to your nail tech.</p>
 </div>
</div></section>

<section class="np-sec np-soft"><div class="np-wrap">
 <h2 class="np-h2">What you can <em>do</em> here</h2>
 <ul class="np-rows">
  <li><a class="np-row" href="/"><span class="np-row__ico">{ico("hand")}</span><span><h3>Try nail designs on your own hand or feet</h3><p>Upload or take a photo and switch between 16 designs, 5 shapes and 3 lengths, from berry chrome to a classic French tip.</p></span><span class="np-row__go">{ico("arrow")}</span></a></li>
  <li><a class="np-row" href="/blog/"><span class="np-row__ico">{ico("sparkles")}</span><span><h3>Find your next nail idea</h3><p>Seasonal nail ideas, easy designs for short nails and a guide to every nail shape, all written to help you choose.</p></span><span class="np-row__go">{ico("arrow")}</span></a></li>
  <li><a class="np-row" href="/"><span class="np-row__ico">{ico("download")}</span><span><h3>Save the look you love</h3><p>Download your try-on as an image to show your nail tech, pin it to a board or send it to a friend.</p></span><span class="np-row__go">{ico("arrow")}</span></a></li>
 </ul>
</div></section>

<section class="np-sec np-band"><div class="np-wrap np-band__grid">
 <span class="np-band__lock">{ico("lock")}</span>
 <div><h2 class="np-h2">Your photos stay <em>on your phone</em></h2><p>The try-on runs entirely in your browser. Your photos are never uploaded to our servers, never stored and never seen by anyone else.</p></div>
 <a class="np-btn np-btn--ghost" href="/privacy-policy/">Read our privacy policy</a>
</div></section>

<section class="np-sec np-close"><div class="np-wrap">
 <h2 class="np-h2">Have an idea for a <em>new design?</em></h2>
 <p class="np-lede">Tell us the nail look you want to try next, or something we should fix. We read every message.</p>
 <div class="np-actions"><a class="np-btn np-btn--main" href="/contact/">Send us a message {ico("arrow")}</a></div>
</div></section>
</div>'''

# ---------- Contact ----------
TOPICS = ["Question about the try-on", "Nail design request", "Brand collaboration", "Something else"]
chips = "".join(f'<label class="np-chip"><input type="radio" name="np_topic" value="{t}"{" checked" if i == 0 else ""}><span>{t}</span></label>' for i, t in enumerate(TOPICS))
contact = f'''<div class="np-page np-contact-page">
<section class="np-hero"><div class="np-wrap np-contact">
 <div class="np-enter">
  <h1 class="np-h1">Say hi to <em>Nailpixa</em></h1>
  <p class="np-lede">Questions about the try-on tool, a nail design you'd love to see, or a brand collaboration? Send us a message and we'll reply within 2 to 3 working days.</p>
  <div class="np-quick">
   <h2>Quick answers</h2>
   <details><summary>The tool can't find my nails</summary><p>Use bright, even light and show the back of your hand with your fingers spread apart. If a nail is missed, tap on it to place a design yourself.</p></details>
   <details><summary>Are my photos uploaded anywhere?</summary><p>No. The try-on works entirely in your browser, so your photos are never uploaded or stored.</p></details>
   <details><summary>Working with brands</summary><p>Pick Brand collaboration below and tell us your brand name, website and a short description of your idea.</p></details>
  </div>
  <p class="np-also">Daily nail inspiration lives on <a class="np-link" href="https://www.pinterest.com/jackehaikel/" target="_blank" rel="noopener">our Pinterest</a>.</p>
 </div>
 <div class="np-form-card">
  <form class="np-form" id="np-contact" action="/wp-admin/admin-ajax.php" method="post" novalidate>
   <div><h2>Send a message</h2><p class="np-muted" style="margin:0;font-size:15.5px">All fields are needed so we can reply.</p></div>
   <input type="hidden" name="action" value="np_contact"><input type="hidden" name="np_t" value="">
   <div class="np-hp" aria-hidden="true"><label>Website <input type="text" name="np_website" tabindex="-1" autocomplete="off"></label></div>
   <div class="np-two">
    <div class="np-field" data-f="np_name"><label for="np-name">Your name</label><input id="np-name" type="text" name="np_name" autocomplete="name" placeholder="Jess" maxlength="80"><p class="np-err">Please add your name.</p></div>
    <div class="np-field" data-f="np_email"><label for="np-email">Email</label><input id="np-email" type="email" name="np_email" autocomplete="email" placeholder="you@email.com" maxlength="120"><p class="np-err">Please add an email we can reply to.</p></div>
   </div>
   <div class="np-field"><fieldset><legend>What's it about?</legend><div class="np-chips">{chips}</div></fieldset></div>
   <div class="np-field" data-f="np_message"><label for="np-msg">Message</label><textarea id="np-msg" name="np_message" placeholder="Tell us a little more…" maxlength="3000"></textarea><p class="np-err">Please write a short message (at least 10 characters).</p></div>
   <p class="np-form-msg" role="alert"></p>
   <button class="np-btn np-btn--main" type="submit">Send message {ico("send")}</button>
   <p class="np-form-note">We only use your email to reply to you.</p>
  </form>
  <div class="np-sent" role="status" tabindex="-1"><span class="np-sent__badge">{ico("check")}</span><h3>Message sent!</h3><p>Thanks for writing to Nailpixa. We'll reply to your email within 2 to 3 working days.</p></div>
 </div>
</div></section>
</div>'''

def block(html):
    return "<!-- wp:html -->\n" + html + "\n<!-- /wp:html -->"

(ROOT / "pages" / "about-block.html").write_text(block(about), encoding="utf-8")
(ROOT / "pages" / "contact-block.html").write_text(block(contact), encoding="utf-8")

# ---------- PHP snippet ----------
blog_fan = fan("fb", 5, 20)
cta_fan = fan("fc", 3, 24)
php = r'''/**
 * Nailpixa pages: styles for About, Contact, Blog and posts, the contact form mailer,
 * the blog header, the post feature image, the end-of-post call to action and related posts.
 */

/* the inbox that receives contact form messages (never printed on the site) */
define( 'NP_CONTACT_TO', 'your-inbox@example.com' );

add_action( 'wp_head', function () { ?>
<style id="nailpixa-pages">
''' + CSS + r'''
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
 <div class="np-blog-head__art">''' + blog_fan + r'''</div>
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
	$cta = '<aside class="np-cta"><div><h2>Try these nails on your own hand</h2><p>Upload a photo and test colours, shapes and lengths in seconds. It\'s free, and your photo stays on your phone.</p><a class="np-btn np-btn--main" href="/">Open the nail try-on <svg class="np-ico" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg></a></div><div>''' + cta_fan.replace("'", "\\'") + r'''</div></aside>';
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
'''
# tool/ gets the safe copy for GitHub; local/ (git-ignored) gets the one to paste into WordPress
(ROOT / "tool" / "pages-snippet.php").write_text(php, encoding="utf-8")
config = ROOT / "config.local.json"
if config.exists():
    inbox = json.loads(config.read_text(encoding="utf-8"))["contact_email"]
    (ROOT / "local").mkdir(exist_ok=True)
    (ROOT / "local" / "pages-snippet.php").write_text(php.replace("your-inbox@example.com", inbox), encoding="utf-8")
else:
    print("config.local.json is missing: local/pages-snippet.php was not made (see README)")

# local preview (approximation, for quick visual checks)
prev = f'''<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>preview</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@1,600;1,700&family=Poppins:wght@400;500;600&display=swap">
<style>:root{{--np-berry:#C8356B;--np-blush:#F9D3DF;--np-plum:#3B1430;--np-soft:#FFF5F8;--np-line:#F0C9D6}}body{{margin:0;font-family:Poppins,sans-serif;color:#3B1430}}*{{box-sizing:border-box}}{CSS}</style></head><body>{about}<hr>{contact}</body></html>'''
(ROOT / "pages" / "preview.html").write_text(prev, encoding="utf-8")
print("ok", len(php))
