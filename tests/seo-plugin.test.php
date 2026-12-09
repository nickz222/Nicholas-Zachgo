<?php
// Run: php tests/seo-plugin.test.php [dir-with-saved-pages]  (stubs the WordPress functions the plugin uses)
define( 'ABSPATH', __DIR__ );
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
check( 'H1 replaced, H2 with same text untouched', '<h1 class="x">Sell Your House Fast for Cash in Kansas City &amp; Independence, MO</h1><h2 class="x">Sell Your House</h2>' === $out );
$c = tph_seo_fix_html( '<span class="elementor-counter-number" data-duration="2000" data-to-value="180" data-from-value="0">0</span>' );
check( 'counter prints real number', false !== strpos( $c, '>180</span>' ) );

// Against real saved pages, when given.
$dir = $argv[1] ?? '';
if ( $dir && is_dir( $dir ) ) {
	$GLOBALS['slug'] = 'terms-of-use';
	$out = tph_seo_fix_html( file_get_contents( "$dir/pg_terms-of-use.html" ) );
	check( 'live terms: Dallas address replaced', false === strpos( $out, 'Greenville Avenue' ) && false !== strpos( $out, '25209 E Blue Mills Rd, Independence, MO 64058' ) );
	foreach ( [ 'home', 'sell-your-house', 'about-us', 'contact-us', 'faqs', 'how-it-works' ] as $slug ) {
		$GLOBALS['slug'] = $slug;
		$out = tph_seo_fix_html( file_get_contents( "$dir/pg_$slug.html" ) );
		preg_match_all( '#<h1\b[^>]*>(.*?)</h1>#s', $out, $h1 );
		check( "live $slug: exactly one H1 -> " . strip_tags( $h1[1][0] ?? '' ), 1 === count( $h1[1] ) );
		if ( isset( TPH_SEO_PAGES[ $slug ]['h1'] ) ) {
			check( "live $slug: H1 changed", $h1[1][0] === TPH_SEO_PAGES[ $slug ]['h1'][1] );
		}
		check( "live $slug: no counters stuck at 0", ! preg_match( '#data-to-value="[1-9]\d*"[^>]*>0</span>#', $out ) );
		check( "live $slug: typo fixed", false === strpos( $out, 'How We WOrk' ) && false === strpos( $out, 'Turning Point Investment?' ) );
	}
}
echo $fails ? "\n$fails FAILED\n" : "\nALL PASSED\n";
exit( $fails ? 1 : 0 );
