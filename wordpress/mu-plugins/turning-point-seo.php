<?php
/**
 * Plugin Name: Turning Point Homes - SEO fixes
 * Description: Keyword-targeted page titles and H1s, Open Graph tags for link previews,
 *              founder/website/breadcrumb schema, counters Google can read, and small copy fixes.
 *
 * Install: upload to wp-content/mu-plugins/ next to turning-point-leads.php, then
 *          LiteSpeed Cache > Toolbox > Purge All so the cached pages refresh.
 * Remove:  delete this file (and purge the cache). Nothing is stored in the database.
 *
 * It only changes what is sent to the browser. Your Elementor pages are not edited, so
 * if you later change a heading in Elementor, update the matching line in TPH_SEO_PAGES.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/*
 * Per page: SEO title (the blue link in Google, keep under ~60 characters), the H1 that
 * replaces the current one, and the description used for link previews (Facebook, texts).
 * Key = page slug; 'home' = the home page.
 */
const TPH_SEO_PAGES = [
	'home'            => [
		'title' => 'We Buy Houses Kansas City & Independence MO | Turning Point',
		'desc'  => 'Turning Point Homes buys houses for cash in Kansas City, Independence & nearby. Sell as-is, no repairs or fees, and close when you want. Get an offer.',
	],
	'sell-your-house' => [
		'title'  => 'Sell My House Fast Kansas City | Fair Cash Offer',
		'h1'     => [ 'Sell Your House', 'Sell Your House Fast for Cash in Kansas City &amp; Independence, MO' ],
		'desc'   => 'Sell your house fast for cash in Kansas City & Independence, MO. No repairs, no fees, no showings. Get a fair cash offer and close on your timeline.',
		'crumb'  => 'Sell Your House',
	],
	'how-it-works'    => [
		'title' => 'How Our Cash Offers Work | Turning Point Homes',
		'h1'    => [ 'How it works', 'How Selling Your House for Cash Works' ],
		'desc'  => 'How selling to Turning Point Homes works: tell us about your house, get a fair cash offer, and close on the date you pick. No repairs, fees or showings.',
		'crumb' => 'How It Works',
	],
	'about-us'        => [
		'title' => 'About Turning Point Homes | Local Home Buyer, Independence MO',
		'h1'    => [ 'About Us', 'About Turning Point Homes, a Local Cash Home Buyer in Independence, MO' ],
		'desc'  => 'Meet Turning Point Homes, a local cash home buyer based in Independence, MO. Learn how we work and who we help across the Kansas City area.',
		'crumb' => 'About Us',
	],
	'contact-us'      => [
		'title' => 'Contact Turning Point Homes | Independence, MO',
		'h1'    => [ 'Contact Us', 'Contact Turning Point Homes' ],
		'desc'  => 'Contact Turning Point Homes in Independence, MO for a free, no-obligation cash offer on your house. Call, text, email, or fill out our quick form.',
		'crumb' => 'Contact Us',
	],
	'faqs'            => [
		'title' => 'Selling Your House for Cash in Kansas City: FAQs',
		'h1'    => [ 'Frequently Asked Questions', 'Selling Your House for Cash: Frequently Asked Questions' ],
		'desc'  => 'Answers to common questions about selling your house for cash to Turning Point Homes in Kansas City & Independence, MO: fees, repairs, timing and offers.',
		'crumb' => 'FAQs',
	],
];

// Fixes applied on every page: typo, brand name, founder photo alt text, and a Dallas, TX
// address left in the Terms of Use template (Google sees conflicting addresses for the business).
const TPH_COPY_FIXES = [
	'>How We WOrk<'                         => '>How We Work<',
	'>Why Choose Turning Point Investment?<' => '>Why Choose Turning Point Homes?<',
	'alt="Nicolas Zachgo"'                  => 'alt="Nicholas Zachgo, founder of Turning Point Homes"',
	'6500 Greenville Avenue, Suite 400 Dallas, TX 75206' => '25209 E Blue Mills Rd, Independence, MO 64058',
];

// Image shown when a page is shared (Facebook, iMessage, LinkedIn).
const TPH_SHARE_IMAGE = '/wp-content/uploads/2025/11/Turning-point-investment.webp';

function tph_seo_slug() {
	if ( is_front_page() ) {
		return 'home';
	}
	$obj = get_queried_object();
	return ( is_page() && $obj && isset( $obj->post_name ) ) ? $obj->post_name : '';
}

function tph_seo_page() {
	$slug = tph_seo_slug();
	return TPH_SEO_PAGES[ $slug ] ?? null;
}

/* 1. Page titles ----------------------------------------------------- */

add_filter(
	'pre_get_document_title',
	function ( $title ) {
		$page = tph_seo_page();
		return $page ? $page['title'] : $title;
	},
	20
);

/* 2. Open Graph / Twitter tags + extra schema ------------------------- */

add_action( 'wp_head', 'tph_seo_head', 5 );

function tph_seo_head() {
	$page = tph_seo_page();
	if ( ! $page ) {
		return;
	}
	$slug = tph_seo_slug();
	$url  = 'home' === $slug ? home_url( '/' ) : home_url( '/' . $slug . '/' );
	$img  = home_url( TPH_SHARE_IMAGE );
	$tags = [
		'og:type'        => 'website',
		'og:site_name'   => 'Turning Point Homes',
		'og:locale'      => 'en_US',
		'og:title'       => $page['title'],
		'og:description' => $page['desc'],
		'og:url'         => $url,
		'og:image'       => $img,
	];
	foreach ( $tags as $prop => $val ) {
		echo '<meta property="' . esc_attr( $prop ) . '" content="' . esc_attr( $val ) . '">' . "\n";
	}
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";

	foreach ( tph_seo_schema( $slug, $page, $url ) as $schema ) {
		echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
	}
}

function tph_seo_schema( $slug, $page, $url ) {
	$business = [ '@id' => home_url( '/#business' ) ];
	$out      = [];
	if ( 'home' === $slug ) {
		$out[] = [
			'@context'  => 'https://schema.org',
			'@type'     => 'WebSite',
			'@id'       => home_url( '/#website' ),
			'name'      => 'Turning Point Homes',
			'url'       => home_url( '/' ),
			'publisher' => $business,
		];
	} else {
		$out[] = [
			'@context'        => 'https://schema.org',
			'@type'           => 'BreadcrumbList',
			'itemListElement' => [
				[ '@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => home_url( '/' ) ],
				[ '@type' => 'ListItem', 'position' => 2, 'name' => $page['crumb'], 'item' => $url ],
			],
		];
	}
	if ( 'about-us' === $slug ) {
		// Ties the business to a real, named owner: a trust signal for "we buy houses" sites.
		$out[] = [
			'@context' => 'https://schema.org',
			'@type'    => 'Person',
			'@id'      => home_url( '/about-us/#nicholas-zachgo' ),
			'name'     => 'Nicholas Zachgo',
			'jobTitle' => 'Founder',
			'worksFor' => $business,
			'image'    => home_url( '/wp-content/uploads/2024/09/Nicolas-Zachgo-scaled.jpg' ),
			'url'      => home_url( '/about-us/' ),
		];
	}
	return $out;
}

/* 3. H1s, counters and copy fixes in the final HTML ------------------- */

add_action(
	'template_redirect',
	function () {
		if ( ! is_admin() && ! wp_doing_ajax() ) {
			ob_start( 'tph_seo_fix_html' );
		}
	},
	20
);

function tph_seo_fix_html( $html ) {
	$page = tph_seo_page();
	if ( $page && ! empty( $page['h1'] ) ) {
		list( $old, $new ) = $page['h1'];
		$html = preg_replace(
			'#(<h1\b[^>]*>)\s*' . preg_quote( $old, '#' ) . '\s*(</h1>)#',
			'${1}' . $new . '${2}',
			$html,
			1
		);
	}

	// Elementor counters print "0" and count up with JavaScript, so Google reads
	// "0+ Houses Purchased". Print the real number; the animation still runs.
	$html = preg_replace(
		'#(<span class="elementor-counter-number"[^>]*data-to-value="(\d+)"[^>]*>)0(</span>)#',
		'${1}${2}${3}',
		$html
	);

	return strtr( $html, TPH_COPY_FIXES );
}
