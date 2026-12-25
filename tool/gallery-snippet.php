/**
 * Nailpixa community gallery. Shortcode: [nailpixa_gallery]
 * Visitors share a hand or feet photo; it stays hidden until it is approved in wp-admin > Gallery looks.
 */

add_action( 'init', function () {
	register_post_type( 'np_look', array(
		'labels'          => array( 'name' => 'Gallery looks', 'singular_name' => 'Look', 'edit_item' => 'Edit look', 'search_items' => 'Search looks', 'not_found' => 'No looks yet.' ),
		'public'          => false,
		'show_ui'         => true,
		'show_in_rest'    => false,
		'menu_icon'       => 'dashicons-format-gallery',
		'menu_position'   => 21,
		'supports'        => array( 'title' ),
		'capability_type' => 'post',
		'map_meta_cap'    => true,
		'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
	) );
} );

/* ---------- helpers ---------- */
function np_look_data( $id ) {
	$img  = (int) get_post_meta( $id, '_np_img', true );
	$tile = $img ? wp_get_attachment_image_src( $img, 'medium_large' ) : false;
	$full = $img ? wp_get_attachment_image_src( $img, 'full' ) : false;
	if ( ! $tile || ! $full ) { return null; }
	$part = 'feet' === get_post_meta( $id, '_np_part', true ) ? 'feet' : 'hands';
	$name = (string) get_post_meta( $id, '_np_name', true );
	$cap  = (string) get_post_meta( $id, '_np_caption', true );
	$alt  = trim( (string) get_post_meta( $img, '_wp_attachment_image_alt', true ) );
	return array(
		'id'      => (int) $id,
		'src'     => $tile[0],
		'full'    => $full[0],
		'w'       => (int) $full[1],
		'h'       => (int) $full[2],
		'part'    => $part,
		'name'    => $name,
		'caption' => $cap,
		'alt'     => $alt ? $alt : ( $cap ? $cap : ( 'feet' === $part ? 'Pedicure look' : 'Nail look' ) ) . ( $name ? ' by ' . $name : '' ),
	);
}

function np_looks_query( $part, $page, $per = 24 ) {
	$args = array( 'post_type' => 'np_look', 'post_status' => 'publish', 'posts_per_page' => $per, 'paged' => max( 1, $page ), 'orderby' => array( 'date' => 'DESC', 'ID' => 'DESC' ), 'fields' => 'ids' );
	if ( in_array( $part, array( 'hands', 'feet' ), true ) ) { $args['meta_query'] = array( array( 'key' => '_np_part', 'value' => $part ) ); }
	$q = new WP_Query( $args );
	return array( 'items' => array_values( array_filter( array_map( 'np_look_data', $q->posts ) ) ), 'more' => $page < $q->max_num_pages );
}

function np_look_delete( $id ) {
	if ( 'np_look' !== get_post_type( $id ) ) { return; }
	wp_delete_post( $id, true ); /* the hook below removes the photo files too */
}

add_action( 'before_delete_post', function ( $id ) {
	if ( 'np_look' !== get_post_type( $id ) ) { return; }
	$img = (int) get_post_meta( $id, '_np_img', true );
	if ( $img ) { wp_delete_attachment( $img, true ); }
} );

/* refresh the cached gallery page whenever a look appears or disappears */
function np_gallery_purge() { do_action( 'litespeed_purge_url', home_url( '/gallery/' ) ); }
add_action( 'transition_post_status', function ( $new, $old, $post ) {
	if ( 'np_look' === $post->post_type && $new !== $old && ( 'publish' === $new || 'publish' === $old ) ) { np_gallery_purge(); }
}, 10, 3 );
add_action( 'deleted_post', function ( $id, $post ) {
	if ( $post && 'np_look' === $post->post_type ) { np_gallery_purge(); }
}, 10, 2 );

/* a salted, one-way visitor key: used for limits only, the address itself is never stored */
function np_visitor_key( $what ) { return 'np_' . $what . '_' . substr( hash_hmac( 'sha256', $_SERVER['REMOTE_ADDR'] ?? '', wp_salt() ), 0, 24 ); }

function np_look_mail( $subject, $body ) {
	if ( ! defined( 'NP_CONTACT_TO' ) || get_transient( 'np_look_mailed' ) ) { return; }
	set_transient( 'np_look_mailed', 1, 20 * MINUTE_IN_SECONDS ); /* at most one email every 20 minutes */
	wp_mail( NP_CONTACT_TO, '[Nailpixa] ' . $subject, $body, array( 'Content-Type: text/plain; charset=UTF-8', 'From: Nailpixa <wordpress@nailpixa.com>' ) );
}

/* ---------- list, one look ---------- */
function np_looks_ajax() {
	if ( ! empty( $_GET['id'] ) ) {
		$id = (int) $_GET['id'];
		$d  = ( 'np_look' === get_post_type( $id ) && 'publish' === get_post_status( $id ) ) ? np_look_data( $id ) : null;
		$d ? wp_send_json_success( $d ) : wp_send_json_error( null, 404 );
	}
	wp_send_json_success( np_looks_query( sanitize_key( $_GET['part'] ?? '' ), max( 1, (int) ( $_GET['pg'] ?? 1 ) ) ) );
}
add_action( 'wp_ajax_np_looks', 'np_looks_ajax' );
add_action( 'wp_ajax_nopriv_np_looks', 'np_looks_ajax' );

/* ---------- share ---------- */
function np_look_fail( $msg, $code = 400 ) { wp_send_json_error( array( 'message' => $msg ), $code ); }

function np_look_text( $s, $max ) {
	$s = sanitize_text_field( (string) $s );
	$s = preg_replace( '~(https?://|www\.)\S+|\S+@\S+\.\S+~i', '', $s ); /* no links or email addresses in public text */
	return trim( mb_substr( $s, 0, $max ) );
}

function np_look_share() {
	$f     = wp_unslash( $_POST );
	$admin = current_user_can( 'manage_options' );
	if ( ! empty( $f['np_website'] ) || (int) ( $f['np_elapsed'] ?? 0 ) < 1500 ) { np_look_fail( 'Please wait a moment and try again.' ); }
	if ( empty( $f['np_ok'] ) ) { np_look_fail( 'Please tick the box so we have your permission to show the photo.' ); }

	$key  = np_visitor_key( 'share' );
	$sent = (int) get_transient( $key );
	if ( ! $admin && $sent >= 6 ) { np_look_fail( 'You have shared a few photos already. Please come back in an hour.', 429 ); }
	if ( ! $admin && (int) wp_count_posts( 'np_look' )->pending >= 300 ) { np_look_fail( 'We have a lot of photos to check right now. Please try again tomorrow.', 503 ); }

	$up = $_FILES['np_photo'] ?? null;
	if ( ! $up || ! is_string( $up['tmp_name'] ) || UPLOAD_ERR_OK !== $up['error'] || ! is_uploaded_file( $up['tmp_name'] ) ) { np_look_fail( 'The photo did not arrive. Please choose it again.' ); }
	if ( $up['size'] > 8 * MB_IN_BYTES ) { np_look_fail( 'That photo is too big. Please choose one under 8 MB.' ); }
	$info = @getimagesize( $up['tmp_name'] );
	if ( ! $info || ! in_array( $info[2], array( IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP ), true ) ) { np_look_fail( 'Please choose a JPG, PNG or WebP photo.' ); }
	list( $w, $h ) = $info;
	if ( min( $w, $h ) < 300 ) { np_look_fail( 'That photo is very small. Please choose one at least 300 pixels wide.' ); }
	if ( $w * $h > 25000000 || max( $w, $h ) / min( $w, $h ) > 3 ) { np_look_fail( 'That photo size is unusual. Please crop it or choose another one.' ); }
	if ( ! function_exists( 'imagecreatefromstring' ) ) { np_look_fail( 'Photo sharing is not available right now.', 500 ); }

	/* redraw the photo from its pixels: removes location, camera data and anything hidden in the file */
	wp_raise_memory_limit( 'image' );
	$src = @imagecreatefromstring( file_get_contents( $up['tmp_name'] ) );
	if ( ! $src ) { np_look_fail( 'That photo could not be opened. Please try another one.' ); }
	$k  = min( 1, 1400 / max( $w, $h ) );
	$nw = max( 1, (int) round( $w * $k ) );
	$nh = max( 1, (int) round( $h * $k ) );
	$dst = imagecreatetruecolor( $nw, $nh );
	imagefill( $dst, 0, 0, imagecolorallocate( $dst, 255, 255, 255 ) );
	imagecopyresampled( $dst, $src, 0, 0, 0, 0, $nw, $nh, $w, $h );
	$dir  = wp_upload_dir();
	$file = 'look-' . bin2hex( random_bytes( 12 ) ) . '.jpg';
	$path = trailingslashit( $dir['path'] ) . $file;
	if ( $dir['error'] || ! imagejpeg( $dst, $path, 86 ) ) { np_look_fail( 'The photo could not be saved. Please try again later.', 500 ); }
	unset( $src, $dst );

	$part = 'feet' === ( $f['np_part'] ?? '' ) ? 'feet' : 'hands';
	$name = np_look_text( $f['np_name'] ?? '', 30 );
	if ( ! $admin && false !== stripos( str_replace( ' ', '', $name ), 'nailpixa' ) ) { $name = ''; }
	$cap   = np_look_text( $f['np_caption'] ?? '', 120 );
	$token = bin2hex( random_bytes( 16 ) );

	$id = wp_insert_post( array(
		'post_type'   => 'np_look',
		'post_status' => 'pending',
		'post_title'  => $cap ? $cap : ( 'feet' === $part ? 'Pedicure look' : 'Nail look' ),
		'meta_input'  => array( '_np_part' => $part, '_np_name' => $name, '_np_caption' => $cap, '_np_token' => hash( 'sha256', $token ) ),
	) );
	if ( ! $id || is_wp_error( $id ) ) { @unlink( $path ); np_look_fail( 'The photo could not be saved. Please try again later.', 500 ); }

	require_once ABSPATH . 'wp-admin/includes/image.php';
	$att = wp_insert_attachment( array( 'post_mime_type' => 'image/jpeg', 'post_title' => $cap ? $cap : ( 'feet' === $part ? 'Pedicure look ' : 'Nail look ' ) . $id, 'post_status' => 'inherit', 'guid' => trailingslashit( $dir['url'] ) . $file ), $path, $id );
	if ( ! $att || is_wp_error( $att ) ) { @unlink( $path ); wp_delete_post( $id, true ); np_look_fail( 'The photo could not be saved. Please try again later.', 500 ); }
	update_post_meta( $id, '_np_img', $att );
	update_post_meta( $att, '_wp_attachment_image_alt', ( $cap ? $cap : ( 'feet' === $part ? 'Pedicure look' : 'Nail look' ) ) . ', ' . ( 'feet' === $part ? 'pedicure' : 'manicure' ) . ' photo' . ( $name ? ' shared by ' . $name : ' from the Nailpixa gallery' ) );
	wp_update_attachment_metadata( $att, wp_generate_attachment_metadata( $att, $path ) );
	set_transient( $key, $sent + 1, HOUR_IN_SECONDS );

	if ( ! $admin ) { np_look_mail( 'New photo waiting for your approval', "Someone shared a look for the Nailpixa gallery.\n\nCheck it here (approve or delete):\n" . admin_url( 'edit.php?post_type=np_look&post_status=pending' ) ); }
	wp_send_json_success( array( 'remove' => home_url( '/gallery/' ) . '#remove=' . $id . '.' . $token ) );
}
add_action( 'wp_ajax_np_look_share', 'np_look_share' );
add_action( 'wp_ajax_nopriv_np_look_share', 'np_look_share' );

/* ---------- the person removes their own photo ---------- */
function np_look_remove() {
	$id  = (int) ( $_POST['id'] ?? 0 );
	$tok = (string) wp_unslash( $_POST['token'] ?? '' );
	$has = 'np_look' === get_post_type( $id ) ? (string) get_post_meta( $id, '_np_token', true ) : '';
	if ( ! $has || ! hash_equals( $has, hash( 'sha256', $tok ) ) ) { np_look_fail( 'This photo was already removed, or the link is not complete.', 404 ); }
	np_look_delete( $id );
	wp_send_json_success();
}
add_action( 'wp_ajax_np_look_remove', 'np_look_remove' );
add_action( 'wp_ajax_nopriv_np_look_remove', 'np_look_remove' );

/* ---------- report: 3 different visitors hide a photo until it is checked again ---------- */
function np_look_report() {
	$id = (int) ( $_POST['id'] ?? 0 );
	if ( 'np_look' !== get_post_type( $id ) || 'publish' !== get_post_status( $id ) ) { wp_send_json_success(); }
	$who  = np_visitor_key( 'report' );
	$list = array_filter( (array) get_post_meta( $id, '_np_reports', true ) );
	if ( ! in_array( $who, $list, true ) ) {
		$list[] = $who;
		update_post_meta( $id, '_np_reports', $list );
		if ( count( $list ) >= 3 ) { wp_update_post( array( 'ID' => $id, 'post_status' => 'pending' ) ); }
		np_look_mail( 'A gallery photo was reported', "A visitor reported a photo in the gallery (" . count( $list ) . " so far). It is hidden automatically after 3 reports.\n\nCheck it here:\n" . admin_url( 'edit.php?post_type=np_look' ) );
	}
	wp_send_json_success();
}
add_action( 'wp_ajax_np_look_report', 'np_look_report' );
add_action( 'wp_ajax_nopriv_np_look_report', 'np_look_report' );

/* ---------- wp-admin: photo, Approve and Delete ---------- */
add_filter( 'manage_np_look_posts_columns', function () {
	return array( 'cb' => '<input type="checkbox">', 'np_photo' => 'Photo', 'title' => 'Caption', 'np_by' => 'Shared by', 'np_state' => 'Status', 'date' => 'Date' );
} );
function np_look_action_url( $do, $id ) { return wp_nonce_url( admin_url( 'admin-post.php?action=np_look_' . $do . '&id=' . $id ), 'np_look_' . $id ); }
add_action( 'manage_np_look_posts_custom_column', function ( $col, $id ) {
	if ( 'np_photo' === $col ) {
		$img = (int) get_post_meta( $id, '_np_img', true );
		if ( $img ) { echo '<a href="' . esc_url( wp_get_attachment_url( $img ) ) . '" target="_blank">' . wp_get_attachment_image( $img, 'medium', false, array( 'style' => 'width:150px;height:auto;border-radius:10px;display:block' ) ) . '</a>'; }
	}
	if ( 'np_by' === $col ) {
		echo esc_html( get_post_meta( $id, '_np_name', true ) ?: 'No name' ) . '<br>' . ( 'feet' === get_post_meta( $id, '_np_part', true ) ? 'Feet' : 'Hands' );
	}
	if ( 'np_state' === $col ) {
		$n = count( array_filter( (array) get_post_meta( $id, '_np_reports', true ) ) );
		if ( 'publish' === get_post_status( $id ) ) { echo '<strong style="color:#1a7f37">In the gallery</strong>'; }
		elseif ( 'pending' === get_post_status( $id ) ) { echo '<strong style="color:#b3261e">Waiting for you</strong><br><a class="button button-primary" style="margin-top:8px" href="' . esc_url( np_look_action_url( 'ok', $id ) ) . '">Approve</a>'; }
		if ( $n ) { echo '<br>Reported by ' . (int) $n; }
	}
}, 10, 2 );
add_filter( 'post_row_actions', function ( $a, $post ) {
	if ( 'np_look' !== $post->post_type || ! current_user_can( 'delete_post', $post->ID ) ) { return $a; }
	$out = array();
	if ( 'publish' !== $post->post_status ) { $out['np_ok'] = '<a href="' . esc_url( np_look_action_url( 'ok', $post->ID ) ) . '">Approve</a>'; }
	if ( isset( $a['edit'] ) ) { $out['edit'] = $a['edit']; }
	$out['np_no'] = '<a style="color:#b3261e" href="' . esc_url( np_look_action_url( 'no', $post->ID ) ) . '" onclick="return confirm(\'Delete this photo for good?\')">Delete photo</a>';
	return $out;
}, 10, 2 );
foreach ( array( 'ok', 'no' ) as $np_do ) {
	add_action( 'admin_post_np_look_' . $np_do, function () use ( $np_do ) {
		$id = (int) ( $_GET['id'] ?? 0 );
		check_admin_referer( 'np_look_' . $id );
		if ( 'np_look' !== get_post_type( $id ) || ! current_user_can( 'ok' === $np_do ? 'publish_posts' : 'delete_post', $id ) ) { wp_die( 'Not allowed.' ); }
		if ( 'ok' === $np_do ) { delete_post_meta( $id, '_np_reports' ); wp_update_post( array( 'ID' => $id, 'post_status' => 'publish' ) ); }
		else { np_look_delete( $id ); }
		wp_safe_redirect( wp_get_referer() ?: admin_url( 'edit.php?post_type=np_look' ) );
		exit;
	} );
}
add_filter( 'bulk_actions-edit-np_look', function ( $a ) { return array( 'np_ok' => 'Approve' ) + $a; } );
add_filter( 'handle_bulk_actions-edit-np_look', function ( $url, $do, $ids ) {
	if ( 'np_ok' === $do && current_user_can( 'publish_posts' ) ) { foreach ( $ids as $id ) { if ( 'np_look' === get_post_type( $id ) ) { delete_post_meta( $id, '_np_reports' ); wp_update_post( array( 'ID' => (int) $id, 'post_status' => 'publish' ) ); } } }
	return $url;
}, 10, 3 );
add_action( 'admin_menu', function () {
	global $menu;
	$c = wp_count_posts( 'np_look' );
	$n = isset( $c->pending ) ? (int) $c->pending : 0;
	if ( ! $n ) { return; }
	foreach ( $menu as $i => $m ) { if ( 'edit.php?post_type=np_look' === $m[2] ) { $menu[ $i ][0] .= ' <span class="awaiting-mod"><span>' . $n . '</span></span>'; } }
}, 99 );

/* ---------- page ---------- */
add_filter( 'body_class', function ( $c ) { if ( is_page( 'gallery' ) ) { $c[] = 'np-designed'; $c[] = 'np-gallery-page'; } return $c; } );

add_shortcode( 'nailpixa_gallery', function () {
	$first = np_looks_query( '', 1 );
	$ico   = function ( $d ) { return '<svg class="np-ico" viewBox="0 0 24 24" aria-hidden="true">' . $d . '</svg>'; };
	ob_start(); ?>
<div class="np-page npg" id="npg" data-ajax="<?php echo esc_url( admin_url( 'admin-ajax.php', 'relative' ) ); ?>" data-more="<?php echo $first['more'] ? 1 : 0; ?>">
<style>
.npg [hidden]{display:none!important}
.npg-head{background:var(--np-soft);padding:clamp(44px,6vw,84px) 0 clamp(28px,3vw,40px)}
.npg-head__row{display:flex;justify-content:space-between;align-items:flex-end;gap:32px;flex-wrap:wrap}
.npg-head .np-h1{max-width:12em}
.npg-head .np-actions{margin:0}
.npg-bar{display:flex;align-items:center;gap:8px;flex-wrap:wrap;padding-bottom:24px;background:var(--np-soft)}
.npg-tab{min-height:44px;padding:0 20px;border-radius:999px;border:1.5px solid #E9B7C9;background:#fff;color:var(--np-plum);font:500 15px/1 Poppins,sans-serif;cursor:pointer;transition:background-color .2s,border-color .2s,color .2s}
.npg-tab:hover,.npg-tab:focus{border-color:var(--np-berry);background:#fff;color:var(--np-plum)}
.npg-tab[aria-pressed=true]{background:var(--np-plum);border-color:var(--np-plum);color:#fff}
.npg-body{background:var(--np-soft);padding:0 0 clamp(64px,8vw,112px);min-height:50vh}
.npg-wall{columns:4;column-gap:12px}
.npg-wall.is-js{columns:auto;display:flex;gap:12px;align-items:flex-start}
.npg-col{flex:1 1 0;min-width:0;display:flex;flex-direction:column;gap:12px}
.npg-tile{display:block;width:100%;margin:0 0 12px;padding:0;border:0;border-radius:16px;overflow:hidden;background:var(--np-blush);cursor:zoom-in;break-inside:avoid;line-height:0}
.npg-tile:hover,.npg-tile:focus{background:var(--np-blush)}
.is-js .npg-tile{margin:0}
.npg-tile img{display:block;width:100%;height:auto;transition:transform .5s cubic-bezier(.16,1,.3,1)}
.npg-tile:hover img{transform:scale(1.025)}
.npg-add{cursor:pointer;aspect-ratio:4/5;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:14px;background:var(--np-berry);color:#fff;font:600 18px/1.3 Poppins,sans-serif;padding:16px;text-align:center;transition:background-color .2s}
.npg-add:hover,.npg-add:focus{background:var(--np-plum);color:#fff}
.npg-add .np-ico{width:38px;height:38px}
.npg-foot{display:flex;justify-content:center;margin-top:36px}
.npg-none{text-align:center;color:#6E4A63;padding:48px 0;font-size:18px}
/* share panel */
.npg-share{background:var(--np-soft);padding-bottom:36px}
.npg-share .np-form-card{padding:clamp(20px,3.2vw,40px)}
.npg-share__top{display:flex;justify-content:space-between;align-items:flex-start;gap:16px;margin-bottom:22px}
.npg-share h2{margin:0}
.npg-x{flex:none;width:44px;height:44px;border-radius:50%;border:1.5px solid #E9B7C9;background:#fff;color:var(--np-plum);display:grid;place-items:center;cursor:pointer;padding:0}
.npg-x:hover,.npg-x:focus{background:var(--np-blush);color:var(--np-plum);border-color:var(--np-berry)}
.npg-grid{display:grid;grid-template-columns:minmax(0,.85fr) minmax(0,1.15fr);gap:clamp(20px,4vw,48px);align-items:start}
.npg-drop{position:relative;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:10px;min-height:340px;border-radius:20px;border:2px dashed #E3A3BA;background:#FFFBFC;text-align:center;padding:24px;cursor:pointer;overflow:hidden;transition:border-color .2s,background-color .2s}
.npg-drop:hover,.npg-drop.is-over{border-color:var(--np-berry);background:var(--np-soft)}
.npg-drop.is-bad{border-color:#B3261E}
.npg-drop input{position:absolute;opacity:0;inset:0;width:100%;height:100%;cursor:pointer}
.npg-drop b{font-size:18px;font-weight:600}
.npg-drop span{font-size:15px;color:#6E4A63;max-width:22em;line-height:1.5}
.npg-drop>.np-ico{width:40px;height:40px;color:var(--np-berry)}
.npg-drop img{max-width:100%;max-height:420px;border-radius:12px;display:block}
.npg-drop.has-img{border-style:solid;padding:12px}
.npg-opt{font-weight:400;color:#6E4A63}
.npg-ok{display:flex;gap:12px;align-items:flex-start;font-size:15px;line-height:1.5;cursor:pointer}
.npg-ok input{flex:none;width:24px;height:24px;margin:0;accent-color:var(--np-berry)}
.npg-keep{display:flex;gap:8px;margin:20px auto 0;max-width:520px}
.npg-keep input{flex:1;min-width:0;min-height:48px;border:1.5px solid #EBC3D1;border-radius:14px;padding:0 14px;font:400 14px Poppins,sans-serif;color:var(--np-plum);background:#FFFBFC}
.npg-keep .np-btn{min-height:48px;padding:0 18px;font-size:15px;width:auto}
/* one look */
.npg-view{width:min(980px,calc(100vw - 24px));max-width:none;max-height:calc(100dvh - 24px);padding:0;border:0;border-radius:28px;background:#fff;color:var(--np-plum);overflow:auto;font-family:Poppins,sans-serif;margin:auto}
.npg-view::backdrop{background:rgba(40,12,32,.72)}
.npg-view__in{display:grid;grid-template-columns:minmax(0,1.3fr) minmax(260px,1fr)}
.npg-view__img{background:var(--np-soft);display:grid;place-items:center}
.npg-view__img img{display:block;max-width:100%;width:auto;height:auto;max-height:calc(100dvh - 24px)}
.npg-view__txt{padding:28px;display:flex;flex-direction:column;gap:14px;align-items:stretch}
.npg-view__txt .npg-x{align-self:flex-end}
.npg-view h2{font-size:24px;line-height:1.3;letter-spacing:-.02em;font-weight:600;margin:0;color:var(--np-plum);overflow-wrap:anywhere}
.npg-view p{margin:0;color:#6E4A63}
.npg-view .np-btn{width:100%}
.npg-plain{border:0;box-shadow:none!important;background:none;color:#6E4A63;font:500 14px/1.4 Poppins,sans-serif;text-decoration:underline;text-underline-offset:3px;min-height:44px;cursor:pointer;padding:0}
.npg-plain:hover,.npg-plain:focus{background:none;color:var(--np-berry)}
@media(max-width:1000px){.npg-wall{columns:3}}
@media(max-width:720px){
 .npg-wall{columns:2;column-gap:8px}.npg-wall.is-js{gap:8px}.npg-col{gap:8px}
 .npg .np-wrap{padding:0 20px}
 .npg-head .np-actions,.npg-head .np-actions .np-btn{width:100%}
 .npg-grid,.npg-view__in{grid-template-columns:minmax(0,1fr)}
 .npg-drop{min-height:210px}
 .npg-view__img img{max-height:62dvh}
 .npg-view__txt{padding:18px 20px 22px}
 .npg-view__txt .npg-x{position:absolute;top:12px;right:12px}
 .npg-view__img{min-height:140px}
 .npg-add{font-size:16px}
}
/* text section under the wall (page content, native blocks) */
.npg-seo{background:#fff;color:var(--np-plum);padding:clamp(64px,8vw,112px) 0;font:400 17px/1.7 Poppins,sans-serif}
.npg-seo__in{max-width:1160px;margin:0 auto;padding:0 28px}
.entry-content .npg-seo .wp-block-group{margin-block:0}
.entry-content .npg-seo h2{margin:0;color:var(--np-plum);font-size:clamp(30px,3.6vw,46px);line-height:1.1;letter-spacing:-.03em;font-weight:600;text-wrap:balance}
.npg-seo h2 em{font-family:"Playfair Display",Georgia,serif;font-style:italic;font-weight:700;color:var(--np-berry);letter-spacing:-.01em;margin-left:.06em}
.entry-content .npg-seo p{margin:0;max-width:62ch;text-wrap:pretty}
.npg-seo__copy{display:grid;grid-template-columns:minmax(0,.8fr) minmax(0,1.2fr);gap:20px clamp(28px,5vw,72px);align-items:start}
.entry-content .npg-seo__text p+p{margin-top:18px}
.npg-seo__text a{color:var(--np-berry);font-weight:600;text-decoration:underline;text-decoration-thickness:1.5px;text-underline-offset:4px;transition:color .2s}
.npg-seo__text a:hover{color:var(--np-plum)}
.npg-seo__cards{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:clamp(16px,2vw,24px)}
.entry-content .npg-seo .npg-seo__cards{margin-top:clamp(36px,4.5vw,60px)}
.entry-content .npg-seo figure{margin:0}
.npg-seo__card{position:relative;transition:transform .25s cubic-bezier(.16,1,.3,1)}
.npg-seo__card figure{border-radius:20px;overflow:hidden;background:var(--np-blush);line-height:0}
.npg-seo__card img{width:100%;height:auto;aspect-ratio:1200/630;object-fit:cover;transition:transform .5s cubic-bezier(.16,1,.3,1)}
.entry-content .npg-seo__card p{margin-top:14px;font-weight:600;font-size:18px;line-height:1.35}
.npg-seo__card p a{color:var(--np-plum);text-decoration:none!important;transition:color .2s}
.npg-seo__card p a::after{content:"";position:absolute;inset:0;border-radius:20px}
.npg-seo__card p a:focus-visible{outline:none}.npg-seo__card p a:focus-visible::after{outline:3px solid var(--np-berry);outline-offset:4px}
.npg-seo--share{background:var(--np-plum);color:#F3DFE8}
.entry-content .npg-seo--share h2{color:#fff!important}
.npg-seo--share h2 em{color:var(--np-blush)}
.npg-seo__split{display:grid;grid-template-columns:minmax(0,1.1fr) minmax(0,.9fr);gap:clamp(32px,6vw,88px);align-items:center}
.entry-content .npg-seo__say p{margin-top:20px}
.entry-content .npg-seo__say .npg-seo__go{margin-top:30px}
.npg-seo__go a{display:inline-flex;align-items:center;justify-content:center;min-height:52px;padding:0 28px;border-radius:999px;background:#fff;color:var(--np-berry);font:600 16px/1 Poppins,sans-serif;text-decoration:none!important;transition:background-color .2s,transform .2s cubic-bezier(.16,1,.3,1)}
.npg-seo__go a:hover{background:var(--np-blush);color:var(--np-plum)}.npg-seo__go a:active{transform:scale(.98)}
.npg-seo__go a:focus-visible{outline:3px solid var(--np-blush);outline-offset:3px}
.npg-seo__pics{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.npg-seo__pics figure{border-radius:20px;overflow:hidden;line-height:0}
.npg-seo__pics img{width:100%;height:auto;aspect-ratio:4/5;object-fit:cover}
.npg-seo--faq{background:var(--np-soft)}
.npg-seo__faq{display:grid;grid-template-columns:minmax(0,.8fr) minmax(0,1.2fr);gap:28px clamp(28px,5vw,72px);align-items:start}
.entry-content .npg-seo__qs h3{margin:0 0 8px;padding-top:26px;border-top:1px solid var(--np-line);color:var(--np-plum);font-size:20px;line-height:1.35;font-weight:600;letter-spacing:-.01em}
.entry-content .npg-seo__qs h3:first-child{padding-top:0;border-top:0}
.entry-content .npg-seo__qs p{padding-bottom:26px;color:#5B3650}
.entry-content .npg-seo__qs p:last-child{padding-bottom:0}
@media(hover:hover){.npg-seo__card:hover{transform:translateY(-2px)}.npg-seo__card:hover img{transform:scale(1.03)}.npg-seo__card:hover p a{color:var(--np-berry)}}
@media(max-width:820px){
 .npg-seo{font-size:16px}.npg-seo__in{padding:0 20px}
 .npg-seo__copy,.npg-seo__split,.npg-seo__faq,.npg-seo__cards{grid-template-columns:minmax(0,1fr)}
 .npg-seo__cards{gap:28px}.npg-seo__go a{width:100%}
}
@media(prefers-reduced-motion:reduce){.npg-seo *{transition:none!important}}
@media(prefers-reduced-motion:reduce){.npg *{transition:none!important;animation:none!important}}
</style>

<section class="npg-head"><div class="np-wrap npg-head__row">
 <div class="np-enter">
  <h1 class="np-h1">Nail looks <em>you</em> can copy</h1>
  <p class="np-lede">Find your next manicure or pedicure here, and share yours so others can try it too.</p>
 </div>
 <div class="np-actions"><button type="button" class="np-btn np-btn--main" data-open><?php echo $ico( '<path d="M12 5v14M5 12h14"/>' ); ?>Share your look</button></div>
</div></section>

<section class="npg-share" id="npg-share" hidden><div class="np-wrap"><div class="np-form-card">
 <div class="npg-share__top"><h2 class="np-h2" tabindex="-1">Share your look</h2><button type="button" class="npg-x" data-close aria-label="Close the share form"><?php echo $ico( '<path d="M18 6 6 18M6 6l12 12"/>' ); ?></button></div>
 <form class="np-form" novalidate>
  <div class="npg-grid">
   <div>
    <label class="npg-drop"><input type="file" accept="image/*" aria-label="Choose a photo of your hand or feet"><?php echo $ico( '<rect x="3" y="3" width="18" height="18" rx="4"/><circle cx="9" cy="9" r="2"/><path d="m21 15-4.5-4.5L6 21"/>' ); ?><b>Choose your photo</b><span>Hands or feet only. Please crop out faces and anything private.</span></label>
    <p class="np-err" data-err="photo">Please choose a photo first.</p>
   </div>
   <div class="np-form">
    <div class="np-field"><fieldset><legend>What does it show?</legend><div class="np-chips">
     <label class="np-chip"><input type="radio" name="np_part" value="hands" checked><span>Hands</span></label>
     <label class="np-chip"><input type="radio" name="np_part" value="feet"><span>Feet</span></label></div></fieldset></div>
    <div class="np-field"><label for="npg-cap">Describe your nails <span class="npg-opt">(optional)</span></label><input type="text" id="npg-cap" name="np_caption" maxlength="120" placeholder="Berry tips, short almond"></div>
    <div class="np-field"><label for="npg-name">Name to show <span class="npg-opt">(optional)</span></label><input type="text" id="npg-name" name="np_name" maxlength="30" autocomplete="nickname" placeholder="A first name or nickname"></div>
    <div class="np-hp" aria-hidden="true"><label>Website<input type="text" name="np_website" tabindex="-1" autocomplete="off"></label></div>
    <div><label class="npg-ok"><input type="checkbox" name="np_ok" value="1"><span>This is my photo, I am 16 or older, and Nailpixa may show it publicly in the gallery. See the <a href="/privacy-policy/">Privacy Policy</a>.</span></label>
    <p class="np-err" data-err="ok">Please tick this box to share your photo.</p></div>
    <p class="np-form-msg" role="alert"></p>
    <button type="submit" class="np-btn np-btn--main">Send my photo</button>
    <p class="np-form-note">We check every photo before it appears. You can remove yours any time.</p>
   </div>
  </div>
 </form>
 <div class="np-sent" tabindex="-1"><div class="np-sent__badge"><?php echo $ico( '<path d="M20 6 9 17l-5-5"/>' ); ?></div><h3>Thank you for sharing!</h3><p>Your photo will appear in the gallery once we have checked it. Save this private link if you ever want to remove it:</p>
  <div class="npg-keep"><input type="text" readonly aria-label="Your private link to remove the photo"><button type="button" class="np-btn np-btn--ghost" data-copy>Copy link</button></div>
  <button type="button" class="npg-plain" data-again>Share another photo</button></div>
</div></div></section>

<section class="npg-share" id="npg-remove" hidden><div class="np-wrap"><div class="np-form-card np-close">
 <h2 class="np-h2" tabindex="-1">Remove your photo?</h2><p class="np-lede">It will be deleted from Nailpixa for good.</p>
 <p class="np-form-msg" role="alert"></p>
 <div class="np-actions"><button type="button" class="np-btn np-btn--main" data-remove>Delete my photo</button><button type="button" class="np-btn np-btn--ghost" data-keep>Keep it</button></div>
</div></div></section>

<section class="npg-body"><div class="np-wrap">
 <div class="npg-bar" role="group" aria-label="Filter looks"><button type="button" class="npg-tab" data-part="" aria-pressed="true">All looks</button><button type="button" class="npg-tab" data-part="hands" aria-pressed="false">Hands</button><button type="button" class="npg-tab" data-part="feet" aria-pressed="false">Feet</button></div>
 <div class="npg-wall">
  <button type="button" class="npg-tile npg-add" data-open><?php echo $ico( '<path d="M12 5v14M5 12h14"/>' ); ?>Add yours</button>
<?php foreach ( $first['items'] as $i => $d ) : ?>
  <button type="button" class="npg-tile" data-look="<?php echo esc_attr( wp_json_encode( $d ) ); ?>"><img src="<?php echo esc_url( $d['src'] ); ?>" width="<?php echo (int) $d['w']; ?>" height="<?php echo (int) $d['h']; ?>" alt="<?php echo esc_attr( $d['alt'] ); ?>"<?php echo $i > 5 ? ' loading="lazy"' : ''; ?>></button>
<?php endforeach; ?>
 </div>
 <p class="npg-none" role="status" hidden></p>
 <div class="npg-foot"><button type="button" class="np-btn np-btn--ghost" data-more-btn<?php echo $first['more'] ? '' : ' hidden'; ?>>Show more looks</button></div>
</div></section>

<dialog class="npg-view" aria-label="Nail look"><div class="npg-view__in">
 <div class="npg-view__img"><img alt=""></div>
 <div class="npg-view__txt"><button type="button" class="npg-x" data-x aria-label="Close"><?php echo $ico( '<path d="M18 6 6 18M6 6l12 12"/>' ); ?></button><h2></h2><p class="npg-by"></p>
  <button type="button" class="np-btn np-btn--main" data-sharelook>Share this look</button>
  <a class="np-btn np-btn--ghost" href="/">Try nails on your hand</a>
  <button type="button" class="npg-plain" data-report>Report this photo</button></div>
</div></dialog>
</div>
	<?php
	return ob_get_clean();
} );

add_action( 'wp_footer', function () {
	if ( ! is_page( 'gallery' ) ) { return; } ?>
<script>
(function(){
 var R=document.getElementById('npg');if(!R)return;
 var $=function(s,p){return (p||R).querySelector(s)},$$=function(s,p){return [].slice.call((p||R).querySelectorAll(s))};
 var AJAX=R.dataset.ajax,wall=$('.npg-wall'),moreBtn=$('[data-more-btn]'),none=$('.npg-none'),add=$('.npg-add');
 var part='',page=1,seq=0,items=$$('.npg-tile[data-look]',wall);

 /* ---- wall ---- */
 function count(){return innerWidth<=720?2:innerWidth<=1000?3:4}
 var cols=0;
 function layout(){cols=count();var els=[add].concat(items),c=[],h=[];wall.classList.add('is-js');wall.textContent='';
  for(var i=0;i<cols;i++){c[i]=document.createElement('div');c[i].className='npg-col';h[i]=0;wall.appendChild(c[i])}
  els.forEach(function(el){var k=h.indexOf(Math.min.apply(0,h)),d=el.dataset.look?JSON.parse(el.dataset.look):{w:4,h:5};c[k].appendChild(el);h[k]+=d.h/d.w+.04})}
 function tile(d){var b=document.createElement('button'),im=document.createElement('img');b.type='button';b.className='npg-tile';b.dataset.look=JSON.stringify(d);im.loading='lazy';im.width=d.w;im.height=d.h;im.alt=d.alt;im.src=d.src;b.appendChild(im);return b}
 addEventListener('resize',function(){if(count()!==cols)layout()});layout();
 function load(reset){var my=++seq;moreBtn.disabled=true;none.hidden=true;if(reset)page=1;
  fetch(AJAX+'?action=np_looks&part='+part+'&pg='+(reset?1:page+1)).then(function(r){return r.json()}).then(function(r){if(my!==seq)return;
   if(!reset)page++;var n=r.data.items.map(tile);items=reset?n:items.concat(n);layout();moreBtn.hidden=!r.data.more;
   if(!items.length){none.textContent=part==='feet'?'No feet looks yet. Yours could be the first.':'No looks here yet. Yours could be the first.';none.hidden=false}
  }).catch(function(){if(my!==seq)return;none.textContent='The looks could not load. Check your connection and try again.';none.hidden=false;moreBtn.hidden=false})
  .then(function(){if(my===seq)moreBtn.disabled=false})}
 /* the page may come from a cache: swap in the newest looks when they differ */
 fetch(AJAX+'?action=np_looks&part=&pg=1',{cache:'no-store'}).then(function(r){return r.json()}).then(function(r){if(seq||!r.success)return;var a=r.data.items;
  if(a.map(function(d){return d.id}).join()!==items.map(function(b){return JSON.parse(b.dataset.look).id}).join()){items=a.map(tile);layout()}moreBtn.hidden=!r.data.more}).catch(function(){});
 moreBtn.addEventListener('click',function(){load(false)});
 $$('.npg-tab').forEach(function(b){b.addEventListener('click',function(){part=b.dataset.part;$$('.npg-tab').forEach(function(x){x.setAttribute('aria-pressed',x===b)});load(true)})});

 /* ---- one look ---- */
 var V=$('.npg-view'),cur=null;
 function clean(){history.replaceState(null,'',location.pathname+location.search)}
 function show(d){cur=d;var im=$('.npg-view__img img');im.src=d.src;im.width=d.w;im.height=d.h;im.alt=d.alt;var big=new Image();big.onload=function(){if(cur===d)im.src=d.full};big.src=d.full;
  $('h2',V).textContent=d.caption||(d.part==='feet'?'Pedicure look':'Nail look');$('.npg-by').textContent=d.name?'Shared by '+d.name:'Shared by a visitor';
  var rp=$('[data-report]');rp.disabled=false;rp.textContent='Report this photo';$('[data-sharelook]').textContent='Share this look';
  history.replaceState(null,'','#look-'+d.id);if(!V.open)V.showModal();V.scrollTop=0}
 wall.addEventListener('click',function(e){var b=e.target.closest('.npg-tile[data-look]');if(b)show(JSON.parse(b.dataset.look))});
 V.addEventListener('close',clean);V.addEventListener('click',function(e){if(e.target===V||e.target.closest('[data-x]'))V.close()});
 function copy(t,b,done){var ok=function(){b.textContent=done};if(navigator.clipboard)navigator.clipboard.writeText(t).then(ok).catch(function(){prompt('Copy this link:',t)});else prompt('Copy this link:',t)}
 $('[data-sharelook]').addEventListener('click',function(){var u=location.origin+location.pathname+'#look-'+cur.id;if(navigator.share)navigator.share({title:cur.caption||cur.alt,url:u}).catch(function(){});else copy(u,this,'Link copied')});
 $('[data-report]').addEventListener('click',function(){var b=this,f=new FormData();b.disabled=true;f.append('action','np_look_report');f.append('id',cur.id);
  fetch(AJAX,{method:'POST',body:f}).then(function(r){if(!r.ok)throw 0;b.textContent='Thank you. We will check this photo.'}).catch(function(){b.disabled=false;b.textContent='Could not send the report. Try again.'})});

 /* ---- share form ---- */
 var P=$('#npg-share'),F=$('form',P),drop=$('.npg-drop'),file=$('input',drop),msg=$('.np-form-msg',F),btn=$('button[type=submit]',F),sent=$('.np-sent',P),blob=null,t0=0,dropHTML=[].slice.call(drop.childNodes,1),purl=null;
 function openShare(focus){P.hidden=false;if(!t0)t0=performance.now();P.scrollIntoView({behavior:matchMedia('(prefers-reduced-motion:reduce)').matches?'auto':'smooth',block:'start'});if(focus!==false)$('h2',P).focus({preventScroll:true})}
 $$('[data-open]').forEach(function(b){b.addEventListener('click',function(){openShare()})});
 $('[data-close]').addEventListener('click',function(){P.hidden=true;if(location.hash==='#share')clean()});
 function err(k,on){$('[data-err='+k+']').style.display=on?'block':'none';if(k==='photo')drop.classList.toggle('is-bad',on)}
 function say(t){msg.textContent=t||'';msg.classList.toggle('is-on',!!t)}
 function setBlob(b){blob=b;if(purl)URL.revokeObjectURL(purl);purl=null;while(drop.childNodes.length>1)drop.removeChild(drop.lastChild);drop.classList.toggle('has-img',!!b);
  if(b){purl=URL.createObjectURL(b);var im=document.createElement('img');im.alt='Your photo';im.src=purl;drop.appendChild(im);var s=document.createElement('span');s.textContent='Tap to change the photo';drop.appendChild(s);err('photo',false)}else dropHTML.forEach(function(n){drop.appendChild(n)})}
 /* shrink on the phone first: faster upload, and location data never leaves the device */
 function take(fl){if(!fl)return;say('');var u=URL.createObjectURL(fl),im=new Image();
  im.onload=function(){var W=im.naturalWidth,H=im.naturalHeight,k=Math.min(1,1400/Math.max(W,H)),c=document.createElement('canvas');URL.revokeObjectURL(u);
   if(Math.min(W,H)<300){setBlob(null);say('That photo is very small. Please choose a bigger one.');return}
   c.width=Math.round(W*k);c.height=Math.round(H*k);var x=c.getContext('2d');x.fillStyle='#fff';x.fillRect(0,0,c.width,c.height);x.drawImage(im,0,0,c.width,c.height);
   c.toBlob(function(b){b?setBlob(b):say('That photo could not be read. Please try another one.')},'image/jpeg',.88)};
  im.onerror=function(){URL.revokeObjectURL(u);setBlob(null);say('That photo could not be opened. Please choose a JPG or PNG.')};im.src=u}
 file.addEventListener('change',function(){take(file.files[0]);file.value=''});
 ['dragover','dragleave','drop'].forEach(function(n){drop.addEventListener(n,function(e){e.preventDefault();drop.classList.toggle('is-over',n==='dragover');if(n==='drop')take(e.dataTransfer.files[0])})});
 F.np_ok.addEventListener('change',function(){if(F.np_ok.checked)err('ok',false)});
 F.addEventListener('submit',function(e){e.preventDefault();say('');err('photo',!blob);err('ok',!F.np_ok.checked);
  if(!blob){file.focus();return}if(!F.np_ok.checked){F.np_ok.focus();return}
  var f=new FormData(F);f.append('action','np_look_share');f.append('np_elapsed',Math.round(performance.now()-t0));f.append('np_photo',blob,'look.jpg');
  btn.disabled=true;btn.textContent='Sending…';
  fetch(AJAX,{method:'POST',body:f,credentials:'same-origin'}).then(function(r){return r.json()}).then(function(r){
   if(r&&r.success){F.hidden=true;$('.npg-keep input').value=r.data.remove;$('[data-copy]').textContent='Copy link';sent.classList.add('is-on');sent.focus();setBlob(null);F.reset();return}
   say(r&&r.data&&r.data.message||'Sorry, your photo could not be sent. Please try again in a minute.')
  }).catch(function(){say('Sorry, your photo could not be sent. Check your connection and try again.')}).then(function(){btn.disabled=false;btn.textContent='Send my photo'})});
 $('[data-copy]').addEventListener('click',function(){var i=$('.npg-keep input');i.select();copy(i.value,this,'Copied')});
 $('[data-again]').addEventListener('click',function(){sent.classList.remove('is-on');F.hidden=false;t0=performance.now();$('h2',P).focus()});

 /* ---- remove my photo ---- */
 var D=$('#npg-remove'),rm=null;
 $('[data-keep]').addEventListener('click',function(){D.hidden=true;clean()});
 $('[data-remove]').addEventListener('click',function(){var b=this,f=new FormData(),m=$('.np-form-msg',D);b.disabled=true;m.classList.remove('is-on');f.append('action','np_look_remove');f.append('id',rm[1]);f.append('token',rm[2]);
  fetch(AJAX,{method:'POST',body:f}).then(function(r){return r.json()}).then(function(r){if(r.success){$('h2',D).textContent='Your photo is deleted';$('.np-lede',D).textContent='Thank you for sharing it with us.';$('.np-actions',D).hidden=true;clean();load(true)}else{m.textContent=r.data.message;m.classList.add('is-on')}})
  .catch(function(){m.textContent='That did not work. Check your connection and try again.';m.classList.add('is-on')}).then(function(){b.disabled=false})});

 /* ---- links into the page ---- */
 function route(){var h=location.hash,m;
  if(h==='#share'){try{var s=JSON.parse(sessionStorage.getItem('npShare')||'null');if(s){sessionStorage.removeItem('npShare');fetch(s.img).then(function(r){return r.blob()}).then(setBlob);F.np_part.value=s.part==='foot'?'feet':'hands';F.np_caption.value=s.caption||''}}catch(e){}openShare()}
  else if(m=h.match(/^#look-(\d+)$/)){if(!V.open)fetch(AJAX+'?action=np_looks&id='+m[1]).then(function(r){return r.json()}).then(function(r){if(r.success)show(r.data);else clean()}).catch(function(){})}
  else if(rm=h.match(/^#remove=(\d+)\.([0-9a-f]+)$/)){D.hidden=false;D.scrollIntoView();$('h2',D).focus({preventScroll:true})}}
 addEventListener('hashchange',route);route();
})();
</script>
<?php } );
