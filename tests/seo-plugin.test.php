<?php
// Run: php tests/seo-plugin.test.php [dir-with-saved-pages]  (stubs the WordPress functions the plugin uses)
define( 'ABSPATH', __DIR__ . '/' ); // WordPress's ABSPATH ends with a slash.
define( 'WPMU_PLUGIN_URL', 'https://investturningpoint.com/wp-content/mu-plugins' );
function remove_action( ...$a ) { $GLOBALS['removed'][] = $a[1]; }
$GLOBALS['hooks'] = [];
$GLOBALS['slug']  = 'home';
function add_action( $h, $cb, $p = 10 ) { $GLOBALS['hooks'][ $h ][] = $cb; }
function add_filter( $h, $cb, $p = 10 ) { $GLOBALS['hooks'][ $h ][] = $cb; }
function home_url( $p = '' ) { return 'https://investturningpoint.com' . $p; }
function esc_attr( $v ) { return htmlspecialchars( $v, ENT_QUOTES ); }
function wp_json_encode( $v, $f = 0 ) { return json_encode( $v, $f ); }
function is_front_page() { return 'home' === $GLOBALS['slug']; }
function is_page() { return true; }
function get_queried_object() { return (object) [ 'post_name' => $GLOBALS['slug'] ]; }
function is_admin() { return false; }
function wp_doing_ajax() { return false; }
function wp_unslash( $v ) { return $v; }
function esc_html( $v ) { return htmlspecialchars( $v ); }
function sanitize_title( $v ) { return preg_replace( '/[^a-z0-9-]/', '', strtolower( $v ) ); }
function add_shortcode( $t, $cb ) { $GLOBALS['hooks'][ 'shortcode_' . $t ][] = $cb; }
$GLOBALS['options'] = []; $GLOBALS['inserted'] = []; $GLOBALS['existing'] = [];
function get_option( $k, $d = false ) { return $GLOBALS['options'][ $k ] ?? $d; }
function update_option( $k, $v ) { $GLOBALS['options'][ $k ] = $v; }
function get_page_by_path( $p ) { return isset( $GLOBALS['existing'][ $p ] ) ? (object) [ 'ID' => $GLOBALS['existing'][ $p ] ] : null; }
function wp_insert_post( $a ) { $GLOBALS['inserted'][] = $a; return 100 + count( $GLOBALS['inserted'] ); }
function is_wp_error( $v ) { return false; }

require __DIR__ . '/../wordpress/mu-plugins/turning-point-seo.php';
$fails = 0;
function check( $n, $ok ) { global $fails; echo ( $ok ? 'PASS ' : 'FAIL ' ) . $n . "\n"; $ok || $fails++; }
$title = function () { return $GLOBALS['hooks']['pre_get_document_title'][0]( 'Default' ); };
$head  = function () { ob_start(); tph_seo_head(); return ob_get_clean(); };

foreach ( TPH_SEO_PAGES as $slug => $p ) {
	check( "$slug title <= 62 chars (" . strlen( $p['title'] ) . ')', strlen( $p['title'] ) <= 62 );
	check( "$slug description <= 160 chars", strlen( $p['desc'] ) <= 160 );
}

$GLOBALS['slug'] = 'home';
check( 'home title replaced', $title() === TPH_SEO_PAGES['home']['title'] );
$h = $head();
check( 'home has og:title', false !== strpos( $h, 'property="og:title"' ) );
check( 'home has WebSite schema', false !== strpos( $h, '"@type":"WebSite"' ) );
check( 'home has no breadcrumb', false === strpos( $h, 'BreadcrumbList' ) );
preg_match_all( '#<script type="application/ld\+json">(.*?)</script>#', $h, $m );
foreach ( $m[1] as $j ) { check( 'schema is valid JSON', null !== json_decode( $j ) ); }

$GLOBALS['slug'] = 'about-us';
$h = $head();
check( 'about has Person schema', false !== strpos( $h, '"@type":"Person"' ) );
check( 'about has breadcrumb', false !== strpos( $h, 'BreadcrumbList' ) );
check( 'og:url is page url', false !== strpos( $h, 'content="https://investturningpoint.com/about-us/"' ) );

$GLOBALS['slug'] = 'privacy-policy';
check( 'unlisted page keeps its title', 'Default' === $title() );
check( 'unlisted page gets no extra head tags', '' === $head() );

$GLOBALS['slug'] = 'sell-your-house';
$out = tph_seo_fix_html( '<h1 class="x">Sell Your House</h1><h2 class="x">Sell Your House</h2>' );
check( 'H1 replaced, H2 with same text untouched', '<h1 class="x">' . TPH_SEO_PAGES['sell-your-house']['h1'][1] . '</h1><h2 class="x">Sell Your House</h2>' === $out );
$c = tph_seo_fix_html( '<span class="elementor-counter-number" data-duration="2000" data-to-value="180" data-from-value="0">0</span>' );
check( 'counter prints real number (180 updated to 300)', false !== strpos( $c, '>300</span>' ) );

// Page creation.
$GLOBALS['existing'] = [ 'stop-foreclosure-kansas-city' => 7 ];
tph_seo_create_pages();
$ncreate = count( array_filter( TPH_SEO_PAGES, function ( $p ) { return ! empty( $p['create'] ); } ) );
check( 'all new pages but the existing one inserted, existing slug reused', $ncreate - 1 === count( $GLOBALS['inserted'] ) && 7 === $GLOBALS['options']['tph_seo_created_pages']['stop-foreclosure-kansas-city'] );
check( 'inserted pages are published with shortcode', 'publish' === $GLOBALS['inserted'][0]['post_status'] && false !== strpos( $GLOBALS['inserted'][0]['post_content'], '[tph_page slug=' ) );
tph_seo_create_pages();
check( 'pages are created only once', $ncreate - 1 === count( $GLOBALS['inserted'] ) );

foreach ( TPH_SEO_PAGES as $slug => $p ) {
	if ( empty( $p['create'] ) ) { continue; }
	$html = tph_seo_page_html( [ 'slug' => $slug ] );
	preg_match_all( '#<h1\b#', $html, $h1 );
	check( "$slug renders, one H1, CTA filled", strlen( $html ) > 3000 && 1 === count( $h1[0] ) && false === strpos( $html, '{{' ) && false !== strpos( $html, '/sell-your-house/' ) );
	preg_match_all( '#href="(/[^"]*)"#', $html, $links );
	foreach ( $links[1] as $l ) {
		$ls = trim( $l, '/' );
		check( "$slug link $l points to a real page", isset( TPH_SEO_PAGES[ $ls ] ) || in_array( $ls, [ 'sell-your-house', 'how-it-works' ], true ) );
	}
	$GLOBALS['slug'] = $slug;
	$out = tph_seo_fix_html( '<html><head><title>x</title></head><body></body></html>' );
	check( "$slug gets a meta description", false !== strpos( $out, '<meta name="description"' ) );
}
check( 'unknown slug renders nothing', '' === tph_seo_page_html( [ 'slug' => '../../etc/passwd' ] ) );
ob_start(); $GLOBALS['hooks']['wp_footer'][0](); $f = ob_get_clean();
check( 'footer links to every footer page', count( TPH_FOOTER_LINKS ) === substr_count( $f, '<a href=' ) );
ob_start(); $GLOBALS['hooks']['wp_footer'][1](); $cb = ob_get_clean();
check( 'phone call bar has tel link and offer link', false !== strpos( $cb, 'href="tel:+18163070725"' ) && false !== strpos( $cb, '/sell-your-house/' ) && false !== strpos( $cb, 'max-width:767px' ) );
foreach ( array_keys( TPH_FOOTER_LINKS ) as $fl ) { check( "footer link $fl is a real page", isset( TPH_SEO_PAGES[ $fl ] ) ); }
$biz = '<script type="application/ld+json">{"@context":"https://schema.org","@type":"LocalBusiness","name":"Turning Point Homes","areaServed":[{"@type":"City","name":"Independence, MO"}]}</script>';
$a = tph_seo_fix_html( $biz );
preg_match( '#>(\{.*\})<#', $a, $am ); $ad = json_decode( $am[1], true );
$names = array_column( $ad['areaServed'], 'name' );
check( 'business schema covers the whole metro, both states', in_array( 'Overland Park, KS', $names, true ) && in_array( 'Johnson County, KS', $names, true ) && in_array( 'Clay County, MO', $names, true ) && 'Turning Point Homes' === $ad['name'] );
check( 'other schema left alone', '<script type="application/ld+json">{"@type":"WebSite"}</script>' === tph_seo_fix_html( '<script type="application/ld+json">{"@type":"WebSite"}</script>' ) );
$GLOBALS['slug'] = 'home';
$y = tph_seo_fix_html( '<span class="elementor-counter-number" data-to-value="15" data-from-value="0">0</span>' );
$expect = (int) gmdate( 'Y' ) - 2019 - ( (int) gmdate( 'n' ) < 2 ? 1 : 0 );
check( "years counter shows $expect, not 15", false !== strpos( $y, '>' . $expect . '</span>' ) );

// Auto-updates: everything but the page builder trio.
$au = end( $GLOBALS['hooks']['auto_update_plugin'] );
check( 'plugins auto-update, builder trio left alone', true === $au( null, (object) [ 'slug' => 'litespeed-cache' ] ) && null === $au( null, (object) [ 'slug' => 'elementor-pro' ] ) && null === $au( null, (object) [ 'slug' => 'elementskit-lite' ] ) );
// readme.html removal.
file_put_contents( ABSPATH . 'readme.html', 'x' );
tph_remove_readme();
check( 'readme.html removed', ! file_exists( ABSPATH . 'readme.html' ) );

// Spam filter (made-up examples shaped like the real leads and the spam in the sheet).
$lead = function ( $phone, $email, $reason ) {
	return [
		'field_69feae3' => [ 'title' => 'Full Name', 'value' => 'Pat Seller' ],
		'name'          => [ 'title' => ' Property Address', 'value' => '100 Example St, Independence MO' ],
		'email'         => [ 'title' => 'Phone', 'value' => $phone ],
		'field_9c7cf18' => [ 'title' => 'Email', 'value' => $email ],
		'field_b62ee84' => [ 'title' => 'Reason For Selling Your House', 'value' => $reason ],
		'field_eb7952f' => [ 'title' => 'I agree to receive transactional or conversational communications via text messages, phone calls, and emails', 'value' => 'on' ],
	];
};
check( 'spam: real-looking seller passes', '' === tph_spam_reason( $lead( '816-555-0142', 'pat@example.net', 'Inherited, needs repairs' ) ) );
check( 'spam: (816) 555-0142 and +1 formats pass', '' === tph_spam_reason( $lead( '(816) 555-0142', 'a@b.net', 'x' ) ) && '' === tph_spam_reason( $lead( '+1 816 555 0142', 'a@b.net', 'x' ) ) );
check( 'spam: email typed in phone box refused', 'phone' === tph_spam_reason( $lead( 'bot@example.com', 'bot@example.com', 'hi' ) ) );
check( 'spam: short foreign number refused', 'phone' === tph_spam_reason( $lead( '89490928', 'a@b.net', 'hi' ) ) );
check( 'spam: links refused', 'link' === tph_spam_reason( $lead( '8165550142', 'a@b.net', 'Get 50% OFF: https://example.shop' ) ) );
check( 'spam: fake @investturningpoint.com sender refused', 'own-domain' === tph_spam_reason( $lead( '8165550142', 'sadie@investturningpoint.com', 'bags' ) ) );
check( 'spam: posted without the page open 3 s refused', 'too-fast' === tph_spam_reason( $lead( '8165550142', 'a@b.net', 'x' ), '', '' ) && 'too-fast' === tph_spam_reason( $lead( '8165550142', 'a@b.net', 'x' ), '', '1' ) );
check( 'spam: real visitor after 40 s passes', '' === tph_spam_reason( $lead( '8165550142', 'a@b.net', 'x' ), '', '40' ) );
check( 'spam: hidden box filled refused', 'honeypot' === tph_spam_reason( $lead( '8165550142', 'a@b.net', 'x' ), 'http://bot' ) );
$vh = end( $GLOBALS['hooks']['elementor_pro/forms/validation'] );
$ah = new class { public $errors = []; function add_error( $f, $m ) { $this->errors[ $f ] = $m; } };
$_POST = [ 'tph_t' => '30' ];
$vh( new class( $lead ) { private $l; function __construct( $l ) { $this->l = $l; } function get( $k ) { return ( $this->l )( '555', 'a@b.net', 'x' ); } }, $ah );
check( 'spam: bad phone error shows on the Phone box', isset( $ah->errors['email'] ) && false !== strpos( $ah->errors['email'], '10-digit' ) );
$ah->errors = [];
$vh( new class( $lead ) { private $l; function __construct( $l ) { $this->l = $l; } function get( $k ) { return ( $this->l )( '8165550142', 'a@b.net', 'x' ); } }, $ah );
check( 'spam: good lead gets no error', [] === $ah->errors );

// Speed.
check( 'emoji script and generator tag removed', in_array( 'print_emoji_detection_script', $GLOBALS['removed'], true ) && in_array( 'wp_generator', $GLOBALS['removed'], true ) );
foreach ( array_merge( array_column( TPH_HEROES, 1 ), TPH_MOBILE_BACKGROUNDS ) as $path ) {
	$file = __DIR__ . '/../wordpress/mu-plugins/tph-assets/' . preg_replace( '#\.\w+$#', '', basename( $path ) ) . '-mobile.webp';
	check( "phone image exists for $path", is_readable( $file ) && filesize( $file ) < 130000 );
}
$GLOBALS['slug'] = 'home';
ob_start(); tph_seo_speed_head(); $sp = ob_get_clean();
check( 'home preloads its top photo for desktop and phone', 2 === substr_count( $sp, 'rel="preload" as="image" fetchpriority="high"' ) && false !== strpos( $sp, 'Turning-Point-Hero-Image-mobile.webp' ) );
check( 'phone background CSS covers every big photo', count( TPH_HEROES ) + count( TPH_MOBILE_BACKGROUNDS ) === substr_count( $sp, ':not(.elementor-motion-effects-element-type-background)' ) );
$GLOBALS['slug'] = 'terms-of-use';
ob_start(); tph_seo_speed_head(); $sp = ob_get_clean();
check( 'pages without a top photo get no preload', false === strpos( $sp, 'preload' ) );

// Against real saved pages, when given.
$dir = $argv[1] ?? '';
if ( $dir && is_dir( $dir ) ) {
	$GLOBALS['slug'] = 'terms-of-use';
	$out = tph_seo_fix_html( file_get_contents( "$dir/pg_terms-of-use.html" ) );
	check( 'live terms: Dallas address replaced', false === strpos( $out, 'Greenville Avenue' ) && false !== strpos( $out, '25209 E Blue Mills Rd, Independence, MO 64058' ) );
	check( 'live terms: California notice removed, 10.8 kept', false === strpos( $out, 'California' ) && false !== strpos( $out, '10.8 Entire Agreement' ) );
	check( 'live terms: no Texas or Dallas left', ! preg_match( '/Texas|Dallas/', $out ) && 2 === substr_count( $out, 'Jackson County, Missouri' ) && false !== strpos( $out, 'laws of the State of Missouri' ) );
	foreach ( [ 'home', 'sell-your-house', 'about-us', 'contact-us', 'faqs', 'how-it-works' ] as $slug ) {
		$GLOBALS['slug'] = $slug;
		$out = tph_seo_fix_html( file_get_contents( "$dir/pg_$slug.html" ) );
		preg_match_all( '#<h1\b[^>]*>(.*?)</h1>#s', $out, $h1 );
		check( "live $slug: exactly one H1 -> " . strip_tags( $h1[1][0] ?? '' ), 1 === count( $h1[1] ) );
		if ( isset( TPH_SEO_PAGES[ $slug ]['h1'] ) ) {
			check( "live $slug: H1 changed", $h1[1][0] === TPH_SEO_PAGES[ $slug ]['h1'][1] );
		}
		check( "live $slug: no counters stuck at 0", ! preg_match( '#data-to-value="[1-9]\d*"[^>]*>0</span>#', $out ) );
		if ( preg_match( '#"@type":"LocalBusiness".*?"areaServed":\[(.*?)\]#s', $out, $ls ) ) { check( "live $slug: schema lists Kansas side", false !== strpos( $ls[1], 'Overland Park, KS' ) && false === strpos( $ls[1], 'Buckner' ) ); }
		check( "live $slug: fonts trimmed to used weights", false === strpos( $out, '900italic' ) && false !== strpos( $out, TPH_FONT_FAMILIES ) );
		check( "live $slug: consent links fixed", false === strpos( $out, '"https:/investturningpoint' ) && false === strpos( $out, "privacy-policy/\n" ) );
		if ( 'home' === $slug ) {
			$sell = file_get_contents( "$dir/pg_sell-your-house.html" );
			$w0   = strpos( $sell, '<div class="elementor-element elementor-element-748b39b' );
			$form = substr( $sell, $w0, strpos( $sell, '</form>', $w0 ) + 7 - $w0 ) . '</div></div>';
			$form = str_replace( 'name="post_id" value="96"', 'name="post_id" value="86"', $form ); // As Elementor renders it on the home page.
			$GLOBALS['tph_home_form'] = tph_home_form_wrap( $form );
			check( 'home form: wraps and points submissions at the Sell page', false !== strpos( $GLOBALS['tph_home_form'], 'name="post_id" value="96"' ) && false !== strpos( $GLOBALS['tph_home_form'], 'class="elementor elementor-96 tph-home-form"' ) );
			check( 'home form: wrong widget is refused', '' === tph_home_form_wrap( '<form><input name="form_id" value="zzz"></form>' ) );
			ob_start(); tph_seo_speed_head(); $speed = ob_get_clean(); // Mentions the hero id in <head> too.
			$withform = tph_seo_fix_html( str_replace( '<head>', '<head>' . $speed, file_get_contents( "$dir/pg_home.html" ) ) );
			$h  = strpos( $withform, 'elementor-top-section elementor-element elementor-element-3ce52ad5' ); $f = strpos( $withform, 'tph-home-form"' ); $n = strpos( $withform, 'elementor-element-1fd06ba' );
			check( 'home form: inserted right after the top section', $h < $f && $f < $n && 1 === substr_count( $withform, 'id="get-offer"' ) );
			check( 'home form: consent links fixed inside it too', false === strpos( $withform, '"https:/investturningpoint' ) );
			$GLOBALS['tph_home_form'] = '';
		}
		if ( false !== strpos( $out, '<form class="elementor-form"' ) ) {
			check( "live $slug: lead form has the hidden spam box", substr_count( $out, '<form class="elementor-form"' ) === substr_count( $out, 'name="tph_website"' ) );
		}
		check( "live $slug: counters don't count up, sliders don't autoplay", ! preg_match( '#data-to-value="(\d+)"[^>]*data-from-value="(?!\1")\d+"#', $out ) && false === strpos( $out, '&quot;autoplay&quot;:true' ) );
		if ( 'home' === $slug ) {
			check( 'live home: 300+ houses purchased', false !== strpos( $out, 'data-to-value="300"' ) && false === strpos( $out, 'data-to-value="180"' ) && false !== strpos( $out, '>300</span>' ) );
		}
		check( "live $slug: no loading screen or slide-ins", false === strpos( $out, '<e-page-transition' ) && false === strpos( $out, 'page-transitions.min.js' ) && false === strpos( $out, 'elementor-invisible' ) && ! preg_match( '#&quot;_?animation&quot;:&quot;fadeIn#', $out ) && false === strpos( $out, "id='e-animation-fadeIn" ) );
		$foot = substr( $out, strpos( $out, 'data-elementor-type="footer"' ) );
		check( "live $slug: footer titles are not H2s, text kept", false === strpos( $foot, '<h2' ) && false !== strpos( $foot, '>Quick Links</p>' ) );
		if ( false !== strpos( $out, '<form class="elementor-form"' ) ) {
			check( "live $slug: every lead form has the timer", substr_count( $out, '<form class="elementor-form"' ) === substr_count( $out, 'name="tph_t"' ) );
		}
		if ( 'home' === $slug ) {
			check( 'live home: area links block before the footer', false !== strpos( $out, 'We Buy Houses Across the Kansas City Metro</h2>' ) && strpos( $out, 'tph-home-areas' ) < strpos( $out, 'data-elementor-type="footer"' ) && 7 === preg_match_all( '#href="https://investturningpoint.com/we-buy-houses-[^"]+"#', substr( $out, strpos( $out, 'tph-home-areas' ), 3000 ) ) );
			check( 'live home: old-name alt text fixed', false === stripos( $out, 'alt="Turning point investment"' ) );
		}
		check( "live $slug: logo says Homes", false === strpos( $out, 'uploads/2024/09/Turning-1' ) && false === strpos( $out, 'removebg-preview' ) && false !== strpos( $out, 'tph-assets/turning-point-homes-logo.png' ) );
		check( "live $slug: typo fixed", false === strpos( $out, 'How We WOrk' ) && false === strpos( $out, 'Turning Point Investment?' ) );
	}
}
echo $fails ? "\n$fails FAILED\n" : "\nALL PASSED\n";
exit( $fails ? 1 : 0 );
