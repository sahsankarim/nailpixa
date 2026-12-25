/**
 * Nailpixa brand: fonts, colours and layout polish (site-wide).
 */
add_action( 'wp_head', function () { ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@1,600;1,700&family=Poppins:wght@400;500;600&display=swap">
<style id="nailpixa-brand">
:root{--np-berry:#C8356B;--np-blush:#F9D3DF;--np-plum:#3B1430;--np-soft:#FFF5F8;--np-line:#F0C9D6;--ast-global-color-0:#C8356B!important;--ast-global-color-1:#3B1430!important}
.entry-meta a,.ast-taxonomy-container a,.cat-links a,.posted-on a,.ast-blog-single-element a{color:var(--np-berry)!important}
body,button,input,select,textarea,.ast-container{font-family:Poppins,system-ui,-apple-system,"Segoe UI",sans-serif}
body{color:var(--np-plum);background:#fff}
h1,h2,h3,h4,h5,h6,.entry-title,.site-title{font-family:Poppins,system-ui,sans-serif;color:var(--np-plum);font-weight:600;letter-spacing:-.01em}
a{color:var(--np-berry)}a:hover,a:focus{color:var(--np-plum)}
.np-accent,h1 em,h2 em{font-family:"Playfair Display",Georgia,serif;font-style:italic;font-weight:700;color:var(--np-berry)}
.np-kicker{display:table;margin:0 auto;background:#fff;border:1px solid var(--np-line);color:var(--np-berry);font-weight:600;font-size:13px;letter-spacing:.08em;text-transform:uppercase;padding:8px 16px;border-radius:999px}
/* header */
.site-header,.main-header-bar{background:#fff;border-bottom:1px solid var(--np-line)}
.custom-logo-link img,.site-logo-img img{max-height:44px;width:auto}
.main-header-menu .menu-link,.ast-header-break-point .main-navigation ul .menu-item .menu-link{color:var(--np-plum);font-weight:500}
.main-header-menu .menu-item:hover>.menu-link,.main-header-menu .current-menu-item>.menu-link,.main-header-menu .current_page_item>.menu-link,.ast-builder-menu .current-menu-item>.menu-link{color:var(--np-berry)!important}
.ast-builder-menu .menu-link:hover{color:var(--np-berry)!important}
.ast-site-identity .site-title,.ast-site-identity .site-description{display:none}
/* buttons */
.wp-block-button__link,button.ast-button,.ast-button,input[type=submit],.button{background:var(--np-berry);border-color:var(--np-berry);color:#fff;border-radius:999px;font-weight:600}
.wp-block-button__link:hover,.ast-button:hover,input[type=submit]:hover{background:var(--np-plum);border-color:var(--np-plum);color:#fff}
/* home: blog cards + faq */
.np-cards{display:grid;grid-template-columns:repeat(3,1fr);gap:20px}
.np-card{display:block;background:#fff;border:1px solid var(--np-line);border-radius:20px;overflow:hidden;text-decoration:none;color:var(--np-plum);transition:transform .2s,box-shadow .2s}
.np-card:hover{transform:translateY(-3px);box-shadow:0 14px 30px -18px rgba(200,53,107,.5);color:var(--np-plum)}
.np-card img{display:block;width:100%;height:auto;aspect-ratio:1200/630;object-fit:cover}
.np-card span{display:block;padding:14px 16px 18px;font-weight:600;font-size:16px;line-height:1.35}
.np-more{text-align:center;margin-top:18px}.np-more a{font-weight:600;text-decoration:none}
.np-faq details{border:1px solid var(--np-line);border-radius:16px;padding:16px 20px;margin-bottom:12px;background:#fff}
.np-faq summary{cursor:pointer;font-weight:600;font-size:17px;list-style:none;position:relative;padding-right:28px}
.np-faq summary::-webkit-details-marker{display:none}
.np-faq summary::after{content:"+";position:absolute;right:0;top:-2px;color:var(--np-berry);font-size:22px}
.np-faq details[open] summary::after{content:"–"}
.np-faq p{margin:10px 0 0;line-height:1.65}
@media(max-width:800px){.np-cards{grid-template-columns:1fr}}
/* blog posts + archive */
.single .entry-content{font-size:18px;line-height:1.75}
.single .entry-content h2{margin-top:1.6em;font-size:30px}
.single .entry-content h3{margin-top:1.3em;font-size:22px;color:var(--np-berry)}
.single .entry-content a{text-decoration:underline;text-underline-offset:3px}
.ast-separate-container,.ast-separate-container .site-content{background:var(--np-soft)}
.ast-separate-container .ast-article-post,.ast-separate-container .ast-article-single{border-radius:24px}
.blog .ast-article-post .post-thumb img,.archive .ast-article-post .post-thumb img{border-radius:16px}
.ast-small-footer,.site-footer{background:var(--np-plum);color:#fff}
.site-footer a,.ast-small-footer a{color:var(--np-blush)!important;text-decoration:none;font-weight:500}.site-footer a:hover{color:#fff!important;text-decoration:underline;text-underline-offset:3px}
</style>
<?php }, 5 );

/* Footer credit: replace Astra's "Powered by" line */
add_filter( 'astra_get_option_footer-copyright-editor', function () {
	return 'Copyright &copy; [current_year] Nailpixa &middot; <a href="/gallery/">Gallery</a> &middot; <a href="/about/">About</a> &middot; <a href="/contact/">Contact</a> &middot; <a href="/privacy-policy/">Privacy Policy</a>';
} );
