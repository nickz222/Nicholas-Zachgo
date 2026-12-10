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
// The mu-plugins folder. On the live site this file is deployed as tph-assets/tph-core-<version>.php
// and loaded by a small turning-point-seo.php (see deploy/deploy-seo.sh), so set by that loader.
if ( ! defined( 'TPH_MU_DIR' ) ) {
	define( 'TPH_MU_DIR', __DIR__ );
}

/*
 * Per page: SEO title (the blue link in Google, keep under ~60 characters), the H1 that
 * replaces the current one, and the description used for link previews (Facebook, texts).
 * Key = page slug; 'home' = the home page.
 */
const TPH_SEO_PAGES = [
	'home'            => [
		'title' => 'We Buy Houses for Cash Kansas City, MO & KS | Turning Point',
		'desc'  => 'Turning Point Homes buys houses for cash across the Kansas City metro, Missouri & Kansas. Sell as-is, no repairs or fees, close when you want. Get an offer.',
	],
	'sell-your-house' => [
		'title'  => 'Sell My House Fast for Cash Kansas City | Free Offer',
		'h1'     => [ 'Sell Your House', 'Sell Your House Fast for Cash Anywhere in the Kansas City Metro' ],
		'desc'   => 'Sell your house fast for cash anywhere in the Kansas City metro, MO & KS. No repairs, fees or showings. Get a fair cash offer and close on your timeline.',
		'crumb'  => 'Sell Your House',
	],
	'how-it-works'    => [
		'title' => 'How Our Cash Offers Work | Turning Point Homes',
		'h1'    => [ 'How it works', 'How Selling Your House for Cash Works' ],
		'desc'  => 'How selling to Turning Point Homes works: tell us about your house, get a fair cash offer, and close on the date you pick. No repairs, fees or showings.',
		'crumb' => 'How It Works',
	],
	'about-us'        => [
		'title' => 'About Turning Point Homes | Kansas City Metro Home Buyer',
		'h1'    => [ 'About Us', 'About Turning Point Homes, a Local Cash Home Buyer in the Kansas City Metro' ],
		'desc'  => 'Meet Turning Point Homes, a local cash home buyer based in Independence, MO. Learn how we work and who we help across the Kansas City metro, MO & KS.',
		'crumb' => 'About Us',
	],
	'contact-us'      => [
		'title' => 'Contact Turning Point Homes | Kansas City Metro Cash Buyer',
		'h1'    => [ 'Contact Us', 'Contact Turning Point Homes' ],
		'desc'  => 'Contact Turning Point Homes for a free, no-obligation cash offer on your house anywhere in the Kansas City metro, MO or KS. Call, text, email, or use our form.',
		'crumb' => 'Contact Us',
	],
	'faqs'            => [
		'title' => 'Selling Your House for Cash in Kansas City: FAQs',
		'h1'    => [ 'Frequently Asked Questions', 'Selling Your House for Cash: Frequently Asked Questions' ],
		'desc'  => 'Answers to common questions about selling your house for cash to Turning Point Homes anywhere in the Kansas City metro: fees, repairs, timing and offers.',
		'crumb' => 'FAQs',
	],
	// Pages this plugin creates (content in tph-pages/<slug>.html, edit and re-upload to change).
	'we-buy-houses-independence-mo'     => [
		'title'  => 'We Buy Houses Independence MO | Fast Cash Offer',
		'desc'   => 'Need to sell your house fast in Independence, MO? Turning Point Homes is a local cash buyer based here. Any condition, no fees, close on your schedule.',
		'crumb'  => 'We Buy Houses Independence, MO',
		'create' => 'We Buy Houses in Independence, MO',
	],
	'we-buy-houses-kansas-city-mo'      => [
		'title'  => 'We Buy Houses Kansas City MO | Cash Offer, Any Condition',
		'desc'   => 'Sell your Kansas City, MO house for cash, as-is. Local buyer since 2019: no repairs, no commissions, no closing costs, and you pick the closing date.',
		'crumb'  => 'We Buy Houses Kansas City, MO',
		'create' => 'We Buy Houses in Kansas City, MO',
	],
	'sell-inherited-house-kansas-city'  => [
		'title'  => 'Sell an Inherited House in Kansas City | Probate Help',
		'desc'   => 'Inherited a house in the Kansas City area? Sell it as-is for cash, leave the belongings behind, and close on a date that works for the family and the estate.',
		'crumb'  => 'Sell an Inherited House',
		'create' => 'Sell an Inherited House in Kansas City',
	],
	'sell-house-as-is-kansas-city'      => [
		'title'  => 'Sell Your House As-Is in Kansas City | Any Condition',
		'desc'   => 'Foundation problems, roof leaks, fire or water damage, a full cleanout? Sell your Kansas City house as-is for cash. No repairs, no cleaning, no commissions.',
		'crumb'  => 'Sell Your House As-Is',
		'create' => 'Sell Your House As-Is in Kansas City',
	],
	'stop-foreclosure-kansas-city'      => [
		'title'  => 'Facing Foreclosure in Kansas City? Sell Your House Fast',
		'desc'   => 'Behind on mortgage payments in the Kansas City area? Learn your options and how a fast cash sale may let you pay off the loan before a foreclosure sale.',
		'crumb'  => 'Facing Foreclosure',
		'create' => 'Facing Foreclosure in Kansas City? Your Options',
	],
	'areas-we-serve'                    => [
		'title'  => 'Areas We Serve: We Buy Houses Across Kansas City MO & KS',
		'desc'   => 'Turning Point Homes buys houses for cash across greater Kansas City: Jackson, Clay, Platte & Cass counties in MO, and Wyandotte & Johnson counties, KS.',
		'crumb'  => 'Areas We Serve',
		'create' => 'Areas We Serve',
	],
	'we-buy-houses-kansas-city-ks'      => [
		'title'  => 'We Buy Houses Kansas City KS | Cash Offer, Any Condition',
		'desc'   => 'Sell your Kansas City, Kansas house for cash, as-is. Local buyer since 2019: no repairs, no commissions, no closing costs, and you pick the closing date.',
		'crumb'  => 'We Buy Houses Kansas City, KS',
		'create' => 'We Buy Houses in Kansas City, KS',
	],
	'we-buy-houses-overland-park-ks'    => [
		'title'  => 'We Buy Houses Overland Park KS | Fast Cash Offer',
		'desc'   => 'Sell your Overland Park house for cash, as-is. No repairs, staging, showings or commissions. Fair offer with the math shown, and you choose the closing date.',
		'crumb'  => 'We Buy Houses Overland Park, KS',
		'create' => 'We Buy Houses in Overland Park, KS',
	],
	'we-buy-houses-olathe-ks'           => [
		'title'  => 'We Buy Houses Olathe KS | Sell As-Is for Cash',
		'desc'   => 'Need to sell your Olathe house fast? Get a fair cash offer from a local buyer. Any condition, no repairs or commissions, and you choose the closing date.',
		'crumb'  => 'We Buy Houses Olathe, KS',
		'create' => 'We Buy Houses in Olathe, KS',
	],
	'we-buy-houses-lees-summit-mo'      => [
		'title'  => "We Buy Houses Lee's Summit MO | Fast Cash Offer",
		'desc'   => "Sell your Lee's Summit house for cash in any condition to a nearby local buyer. No repairs, no commissions, no closing costs. Close on your date.",
		'crumb'  => "We Buy Houses Lee's Summit, MO",
		'create' => "We Buy Houses in Lee's Summit, MO",
	],
	'we-buy-houses-blue-springs-mo'     => [
		'title'  => 'We Buy Houses Blue Springs MO | Fast Cash Offer',
		'desc'   => 'Sell your Blue Springs house fast for cash, as-is, to a local buyer next door in Independence. No repairs or commissions, and you set the closing date.',
		'crumb'  => 'We Buy Houses Blue Springs, MO',
		'create' => 'We Buy Houses in Blue Springs, MO',
	],
	'we-buy-houses-shawnee-ks' => [
		'title'  => 'We Buy Houses Shawnee KS | Cash Offer, Any Condition',
		'desc'   => 'Sell your Shawnee, KS house for cash, as-is. Local Kansas City buyer: no repairs, no showings, no commissions, and you choose the closing date.',
		'crumb'  => 'We Buy Houses Shawnee, KS',
		'create' => 'We Buy Houses in Shawnee, KS',
	],
	'we-buy-houses-lenexa-ks' => [
		'title'  => 'We Buy Houses Lenexa KS | Fast Cash Offer',
		'desc'   => 'Need to sell your Lenexa house fast? Get a fair cash offer from a local buyer. Any condition, no repairs or commissions, and you pick the closing date.',
		'crumb'  => 'We Buy Houses Lenexa, KS',
		'create' => 'We Buy Houses in Lenexa, KS',
	],
	'we-buy-houses-raytown-mo' => [
		'title'  => 'We Buy Houses Raytown MO | Sell As-Is for Cash',
		'desc'   => 'Sell your Raytown house for cash in any condition to a local buyer from Independence. No repairs, no fees, and you set the closing date.',
		'crumb'  => 'We Buy Houses Raytown, MO',
		'create' => 'We Buy Houses in Raytown, MO',
	],
	'we-buy-houses-grandview-mo' => [
		'title'  => 'We Buy Houses Grandview MO | Fast Cash Offer',
		'desc'   => 'Sell your Grandview, MO house fast for cash, as-is. Rentals welcome, tenants in place. No repairs, no commissions, and you choose the closing date.',
		'crumb'  => 'We Buy Houses Grandview, MO',
		'create' => 'We Buy Houses in Grandview, MO',
	],
	'we-buy-houses-liberty-mo' => [
		'title'  => 'We Buy Houses Liberty MO | Cash Offer, Any Condition',
		'desc'   => 'Sell your Liberty, MO house for cash, as-is. Local buyer across Clay County: no repairs, no showings, no commissions, and close on your timeline.',
		'crumb'  => 'We Buy Houses Liberty, MO',
		'create' => 'We Buy Houses in Liberty, MO',
	],
	'we-buy-houses-gladstone-mo' => [
		'title'  => 'We Buy Houses Gladstone MO | Fast Cash Offer',
		'desc'   => 'Need to sell your Gladstone house fast? Fair cash offer from a local Northland buyer. Any condition, no repairs or commissions, close on your date.',
		'crumb'  => 'We Buy Houses Gladstone, MO',
		'create' => 'We Buy Houses in Gladstone, MO',
	],
	'sell-rental-property-kansas-city' => [
		'title'  => 'Sell a Rental Property in Kansas City | Tenants OK',
		'desc'   => 'Done being a landlord? Sell your Kansas City rental for cash, as-is, with tenants still in place. No repairs, no turnovers, no commissions.',
		'crumb'  => 'Sell a Rental Property',
		'create' => 'Sell a Rental Property in Kansas City, Even With Tenants',
	],
	'sell-house-during-divorce-kansas-city' => [
		'title'  => 'Selling a House During Divorce in Kansas City',
		'desc'   => 'Need to sell the house in a divorce? A private cash sale with one written offer and a closing date that fits your settlement. Kansas City MO & KS.',
		'crumb'  => 'Selling During a Divorce',
		'create' => 'Selling a House During a Divorce in Kansas City',
	],
	'sell-house-fast-relocation-kansas-city' => [
		'title'  => 'Relocating? Sell Your Kansas City House Fast for Cash',
		'desc'   => "Moving for work or family? Sell your Kansas City house for cash on your schedule. Close remotely, leave what you don't want, and skip repairs.",
		'crumb'  => 'Relocating',
		'create' => 'Relocating? Sell Your Kansas City House Fast',
	],
	'sell-vacant-house-kansas-city' => [
		'title'  => 'Sell a Vacant House or Code Violation Home | Kansas City',
		'desc'   => 'Sell a vacant Kansas City house for cash, as-is, even with code violations, open permits or city notices. No repairs, no cleanout, close fast.',
		'crumb'  => 'Vacant Houses & Code Violations',
		'create' => 'Sell a Vacant House or One With Code Violations in Kansas City',
	],
	'sell-house-behind-on-taxes-kansas-city' => [
		'title'  => 'Behind on Property Taxes in Kansas City? Sell for Cash',
		'desc'   => 'Behind on property taxes in Missouri or Kansas? A fast cash sale can pay off the back taxes at closing and protect your equity before a tax sale.',
		'crumb'  => 'Behind on Property Taxes',
		'create' => 'Behind on Property Taxes in Kansas City? Your Options',
	],
	'sell-damaged-house-kansas-city' => [
		'title'  => 'Sell a Fire or Water Damaged House in Kansas City',
		'desc'   => 'Fire, flood, burst pipes or foundation damage? Sell your Kansas City house for cash, as-is. No repairs, no cleanup, and you pick the closing date.',
		'crumb'  => 'Sell a Damaged House',
		'create' => 'Sell a Fire, Water or Foundation-Damaged House in Kansas City',
	],
	'sell-my-house-for-cash-kansas-city' => [
		'title'  => 'Sell My House for Cash Kansas City | Honest Guide',
		'desc'   => 'How to sell your house fast for cash in Kansas City, MO & KS: the steps, how long it takes, what it costs, and cash buyer vs agent vs iBuyer compared.',
		'crumb'  => 'Sell My House for Cash',
		'create' => 'Sell My House for Cash in Kansas City',
	],
	'sell-house-without-realtor-kansas-city' => [
		'title'  => 'Sell My House Without a Realtor Kansas City | FSBO',
		'desc'   => 'Two ways to sell your Kansas City house without a realtor: for sale by owner, or a direct cash buyer. Steps, costs and an honest side-by-side comparison.',
		'crumb'  => 'Sell Without a Realtor',
		'create' => 'Sell Your House Without a Realtor in Kansas City',
	],
	'cash-home-buyers-kansas-city' => [
		'title'  => 'Cash Home Buyers Kansas City: Compare Offers, Avoid Scams',
		'desc'   => 'Companies that buy houses for cash in Kansas City compared: local buyers, franchises, iBuyers, marketplaces and wholesalers. Questions to ask, red flags.',
		'crumb'  => 'Cash Home Buyers Kansas City',
		'create' => 'Cash Home Buyers in Kansas City',
	],
	'how-we-calculate-our-offer' => [
		'title'  => 'How We Calculate Our Cash Offer | Turning Point Homes',
		'desc'   => 'See exactly how a Turning Point Homes cash offer is calculated, with a worked example: nearby sales, repairs, costs and profit. No lowball games.',
		'crumb'  => 'How We Calculate Our Offer',
		'create' => 'How We Calculate Your Cash Offer',
	],
];

// Footer links to the pages above, so Google finds them from every page.
const TPH_FOOTER_LINKS = [
	'we-buy-houses-kansas-city-mo'           => 'Kansas City, MO',
	'we-buy-houses-kansas-city-ks'           => 'Kansas City, KS',
	'we-buy-houses-overland-park-ks'         => 'Overland Park',
	'we-buy-houses-olathe-ks'                => 'Olathe',
	'we-buy-houses-shawnee-ks'               => 'Shawnee',
	'we-buy-houses-lenexa-ks'                => 'Lenexa',
	'we-buy-houses-independence-mo'          => 'Independence',
	'we-buy-houses-lees-summit-mo'           => "Lee's Summit",
	'we-buy-houses-blue-springs-mo'          => 'Blue Springs',
	'we-buy-houses-raytown-mo'               => 'Raytown',
	'we-buy-houses-grandview-mo'             => 'Grandview',
	'we-buy-houses-liberty-mo'               => 'Liberty',
	'we-buy-houses-gladstone-mo'             => 'Gladstone',
	'areas-we-serve'                         => 'All Areas We Serve',
];

// Seller situations, linked under the city list in the footer.
const TPH_SITUATION_LINKS = [
	'sell-my-house-for-cash-kansas-city'     => 'Sell My House for Cash',
	'cash-home-buyers-kansas-city'           => 'Compare Cash Buyers',
	'sell-house-without-realtor-kansas-city' => 'Sell Without a Realtor',
	'sell-house-as-is-kansas-city'           => 'Sell As-Is',
	'sell-inherited-house-kansas-city'       => 'Inherited Houses',
	'stop-foreclosure-kansas-city'           => 'Facing Foreclosure',
	'sell-house-behind-on-taxes-kansas-city' => 'Behind on Taxes',
	'sell-rental-property-kansas-city'       => 'Rentals & Tenants',
	'sell-house-during-divorce-kansas-city'  => 'Divorce',
	'sell-house-fast-relocation-kansas-city' => 'Relocating',
	'sell-vacant-house-kansas-city'          => 'Vacant & Code Violations',
	'sell-damaged-house-kansas-city'         => 'Fire & Water Damage',
	'how-we-calculate-our-offer'             => 'How We Calculate Our Offer',
];

// Where the business buys, for the LocalBusiness schema printed by turning-point-leads.php
// (which only listed eastern Jackson County). The whole metro, both sides of State Line.
const TPH_AREA_SERVED = [
	'counties' => [ 'Jackson County, MO', 'Clay County, MO', 'Platte County, MO', 'Cass County, MO', 'Johnson County, KS', 'Wyandotte County, KS' ],
	'cities'   => [
		'Kansas City, MO', 'Kansas City, KS', 'Independence, MO', 'Overland Park, KS', 'Olathe, KS', "Lee's Summit, MO",
		'Blue Springs, MO', 'Shawnee, KS', 'Lenexa, KS', 'Leawood, KS', 'Prairie Village, KS', 'Liberty, MO', 'Gladstone, MO',
		'North Kansas City, MO', 'Raytown, MO', 'Grandview, MO', 'Grain Valley, MO', 'Belton, MO', 'Raymore, MO', 'Parkville, MO',
		'Sugar Creek, MO', 'Oak Grove, MO', 'Bonner Springs, KS', 'Gardner, KS',
	],
];

// Google Business Profile: link to your reviews and the "write a review" page.
const TPH_REVIEWS_URL      = 'https://maps.google.com/maps?cid=16334995720490560397';
// Google Business Profile rating, as of 2026-12-09. Update when the count changes.
const TPH_GOOGLE_RATING = '4.9';
const TPH_GOOGLE_COUNT  = 39;
// Real Google reviews from home sellers (first name and last initial, as shown on Google).
const TPH_SELLER_REVIEWS = [
	[ 'Aidan R.', 'My house needed way too many repairs and I just didn’t have the time or money to deal with it. Turning Point Homes gave me a fair cash offer and made the whole process simple. No fees, no fixing anything, just straight-up honest help.' ],
	[ 'Amy F.', 'They’re honest, down-to-earth, and really care about the people they work with. If you’re in a tough spot and need to sell your house quickly, they make the whole process simple and stress-free. There’s no pressure, no gimmicks.' ],
	[ 'Logan T.', 'Very friendly and helpful staff that communicates well! They were very fair on their offer and made the process so simple for me. I would do business with them again!' ],
	[ 'Devan C.', 'Amazing company to work with. They handled pretty much everything and closed on the date they said they would. I highly recommend!' ],
	[ 'Danita H.', 'I recommend them when you want to sell your house trouble free. The whole team was awesome to work with.' ],
	[ 'Matt B.', 'A pleasure to work with! Communicated well during the process, fair on the agreed upon price, friendly team, and did what was communicated from start to finish.' ],
];
const TPH_WRITE_REVIEW_URL = 'https://search.google.com/local/writereview?placeid=ChIJJxnb004bwYcRjatdrw-QseI';
const TPH_FOUNDED_YEAR     = 2019; // Opening date on your Google Business Profile (Feb 2019).
const TPH_HOUSES_BOUGHT    = 300;  // "Houses Purchased" counter (owner, Dec 2026: 300+). The page builder said 180.

// Fixes applied on every page: typo, brand name, founder photo alt text, and a Dallas, TX
// address left in the Terms of Use template (Google sees conflicting addresses for the business).
const TPH_COPY_FIXES = [
	// Image descriptions (Google Images reads these) still used the old name.
	'alt="Turning point investment"'               => 'alt="Kansas City house bought for cash by Turning Point Homes"',
	'alt="House sold to Turning Point Investment"' => 'alt="House sold for cash to Turning Point Homes in Kansas City"',
	// Form consent links: one was missing a slash ("https:/"), one had a line break inside the URL.
	'href="https:/investturningpoint.com/terms-of-use/"' => 'href="https://investturningpoint.com/terms-of-use/"',
	"privacy-policy/\n\""                   => 'privacy-policy/"',
	// Privacy policy linked to a copy hosted on resimpliwebsites.com; send it to this site's own page.
	'https://resimpliwebsites.com/turningpointhomes/privacy-policy/' => 'https://investturningpoint.com/privacy-policy/',
	'>How We WOrk<'                         => '>How We Work<',
	'>Why Choose Turning Point Investment?<' => '>Why Choose Turning Point Homes?<',
	'alt="Nicolas Zachgo"'                  => 'alt="Nicholas Zachgo, founder of Turning Point Homes"',
	'6500 Greenville Avenue, Suite 400 Dallas, TX 75206' => '25209 E Blue Mills Rd, Independence, MO 64058',
	// Terms of Use: governing law and court venue moved from Texas to Missouri (owner's request, Dec 2026).
	'The laws of the State of Texas'        => 'The laws of the State of Missouri',
	'Dallas County, Texas'                  => 'Jackson County, Missouri',
	'Secretary of State of Texas'           => 'Secretary of State of Missouri',
	// Home H1 and intro: say "for cash" and answer the question in the first lines (Google and AI).
	'We Buy Houses in Kansas City Metro Areas — Fast, Fair, and Hassle-Free' => 'We Buy Houses for Cash in Kansas City — Sell Your House Fast, As-Is',
	'<p>Selling your home doesn’t have to be stressful.' => '<p><strong>Need to sell your house fast for cash in Kansas City?</strong> Turning Point Homes is a local cash home buyer in Independence, MO, buying houses in any condition across the Kansas City metro, Missouri and Kansas. No repairs, no fees, no commissions, and you pick the closing date. Selling your home doesn’t have to be stressful.',
];

// Image shown when a page is shared (Facebook, iMessage, LinkedIn).
/*
 * Speed. On a mid-range phone the pages took 8-12 s to show their main content (Google's
 * "good" is under 2.5 s). The big top photo is a CSS background, found late and sent at full
 * size to phones. Per page: the Elementor section id of the top photo and its upload path.
 * Phones get an 800 px copy from tph-assets/ (about a quarter of the size).
 */
const TPH_HEROES = [
	'home'            => [ '3ce52ad5', '2025/11/Turning-Point-Hero-Image.webp' ],
	'how-it-works'    => [ '332cd7f5', '2025/11/Turning-Point-Homes.webp' ],
	'about-us'        => [ '7aafd5cd', '2025/11/Turning-Point-home.webp' ],
	'faqs'            => [ '3d9c13f0', '2025/11/Hero-Image-1.webp' ],
	'sell-your-house' => [ '2eec3e00', '2025/11/mansion.webp' ],
];
// Other big background photos that get the phone-size copy too (section id => upload path).
const TPH_MOBILE_BACKGROUNDS = [
	'46d14f8f' => '2025/11/Invest-Turning-Point.webp',
	'c6c939a'  => '2025/11/Modern-House.webp',
];
// Google Fonts: the theme asked for all 18 styles of two fonts; the site uses these.
const TPH_FONT_FAMILIES = 'Montserrat%3A400%2C500%2C600%2C700%7COpen+Sans%3A400%2C400italic%2C500%2C600%2C700';

// The FAQ page's questions, answered in short (FAQPage schema and llms.txt).
const TPH_FAQS = [
	[ 'Who pays the closing costs when I sell to Turning Point Homes?', 'Turning Point Homes pays all standard closing costs. There are no real estate commissions or hidden fees, and you receive your money at closing.' ],
	[ 'Do I need to clean my house before selling?', 'No. Leave whatever you do not want: furniture, clothes, food in the fridge. Turning Point Homes handles the cleanout, donates usable furniture and disposes of the rest.' ],
	[ 'Do you buy houses that need major repairs?', 'Yes. Turning Point Homes buys houses in any condition anywhere in the Kansas City metro, from small updates to foundation, roof, fire or water damage. You make no repairs.' ],
	[ 'Can I sell an inherited house?', 'Yes. Turning Point Homes makes a no-obligation cash offer on inherited houses and takes care of the cleanout and repairs, with a closing date that works for the family and the estate.' ],
	[ 'Can I sell my house if there is a lien on it or I owe the IRS?', 'Yes. Liens, back taxes and IRS debt can often be paid off from the sale proceeds at closing, and Turning Point Homes guides you through the process.' ],
	[ 'How is a cash buyer different from a real estate agent?', 'An agent lists your house and finds a buyer, which can take months and typically costs a 3-6% commission. Turning Point Homes buys the house directly for cash: no commission, no repairs, no showings or appraisal, and a closing in as little or as much time as you need.' ],
	[ 'Is there any obligation when I ask for an offer?', 'No. You share details about the property, Turning Point Homes reviews them and makes a fair all-cash offer, and it is entirely your decision whether to accept. No pressure.' ],
];

// Questions shown on the guide pages ({{FAQ}}) and given to Google and AI tools as FAQPage schema.
const TPH_PAGES_UPDATED = 'December 2026'; // The "Updated" date on the guide pages.

const TPH_PAGE_FAQS = [
	'sell-my-house-for-cash-kansas-city' => [
		[ 'Can I sell my house for cash in Kansas City if it needs major repairs?', 'Yes. Cash buyers like Turning Point Homes buy houses as-is in any condition, including foundation, roof, fire or water damage. You make no repairs and do no cleaning.' ],
		[ 'How fast can I sell my house for cash in Kansas City?', 'Often in one to two weeks once the title search is done, because a cash buyer needs no mortgage approval or appraisal. You can also choose a later closing date.' ],
		[ 'Do I pay fees or commissions when I sell for cash?', 'Not with Turning Point Homes. There are no fees or commissions, and we pay the standard closing costs.' ],
		[ 'Will a cash buyer pay full market value?', 'No. A cash offer is lower than a retail sale because the buyer pays for repairs, holding costs and resale. Compare it with what you would net after commissions, repairs and months of carrying costs.' ],
		[ 'Do you buy houses on the Kansas side too?', 'Yes. Turning Point Homes buys across the whole Kansas City metro, including Kansas City KS, Overland Park, Olathe, Shawnee and Lenexa in Kansas, as well as the Missouri side.' ],
		[ 'What is the fastest way to sell my house in Kansas City?', 'Selling to a direct cash buyer is usually fastest: no listing, showings, buyer loan or appraisal. A clean-title cash sale can close in about one to two weeks.' ],
		[ 'Who buys houses for cash near me in Kansas City?', 'Local cash home buyers such as Turning Point Homes in Independence, MO, plus national franchises, iBuyers and online cash-offer marketplaces. Compare written offers, reviews and a local address before choosing.' ],
		[ 'Am I obligated to accept the cash offer?', 'No. The offer is free and comes with no obligation or pressure. You decide.' ],
	],
	'sell-house-without-realtor-kansas-city' => [
		[ 'Can I sell my house without a realtor in Missouri or Kansas?', 'Yes. Selling by owner is legal in both states. A title company handles the title search, mortgage payoff and closing paperwork.' ],
		[ 'How much do I save selling without a realtor?', 'You avoid the listing agent commission. Many buyers still have an agent who expects to be paid, and you may cover repairs and some closing costs. Selling to a cash buyer like Turning Point Homes involves no commissions, and we pay the standard closing costs.' ],
		[ 'Do I need a lawyer to sell my house without a realtor?', 'Not usually. A title company can prepare the closing documents. Consider a real estate attorney if the sale involves probate, a divorce, liens or anything unusual.' ],
		[ 'Can I sell my house as-is without a realtor?', 'Yes. Cash buyers like Turning Point Homes buy houses as-is in any condition, with no repairs, cleaning or showings.' ],
	],
	'cash-home-buyers-kansas-city' => [
		[ 'Are cash home buyers in Kansas City legitimate?', 'Many are, but not all. Check Google reviews, a local address, how long they have operated, proof of funds, and close through a licensed title company you can verify.' ],
		[ 'What is a wholesaler?', 'A wholesaler puts your house under contract and sells that contract to another investor for a fee, instead of buying the house themselves. Ask any buyer whether they are buying with their own money.' ],
		[ 'What companies buy houses for cash in Kansas City?', 'Local direct buyers such as Turning Point Homes, local offices of national "we buy houses" franchises, iBuyers such as Opendoor, cash-offer marketplaces such as HomeLight, Clever and Houzeo, and wholesalers who resell the contract.' ],
		[ 'How many cash offers should I get?', 'Two or three written offers is usually enough to see what your house is worth to a cash buyer. Ask each buyer how they calculated their number.' ],
		[ 'Should I ever pay a cash buyer a fee up front?', 'No. Legitimate cash home buyers do not charge sellers up-front fees.' ],
		[ 'Who is Turning Point Homes?', 'A local cash home buyer based in Independence, MO, buying houses across the Kansas City metro on both the Missouri and Kansas sides since 2019, founded by Nicholas Zachgo.' ],
	],
];

const TPH_SHARE_IMAGE = '/wp-content/uploads/2025/11/Turning-point-investment.webp';

// The slug is read once, at template_redirect (see the output buffer below): by the time the
// buffer is flushed, Elementor templates have reset the main query, so is_front_page() and
// get_queried_object() no longer describe the page being served.
function tph_seo_slug() {
	if ( isset( $GLOBALS['tph_seo_slug'] ) ) {
		return $GLOBALS['tph_seo_slug'];
	}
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

// The pages this plugin creates carry their own styled H1; the Hello Elementor theme
// would print the page title as a second H1 above it.
add_filter(
	'hello_elementor_page_title',
	function ( $show ) {
		$page = tph_seo_page();
		return ( $page && ! empty( $page['create'] ) ) ? false : $show;
	}
);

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

// The questions in a created page's own "FAQ" section (<h3> question, <p> answer), so the
// FAQ already shown on city and situation pages is also given to Google and AI tools.
function tph_file_faqs( $slug ) {
	$file = TPH_MU_DIR . '/tph-pages/' . $slug . '.html';
	if ( empty( TPH_SEO_PAGES[ $slug ]['create'] ) || ! is_readable( $file ) ) {
		return [];
	}
	$html = file_get_contents( $file );
	if ( ! preg_match( '#<h2>[^<]*(?:FAQ|Questions)[^<]*</h2>(.*?)(?:<h2|\{\{|<p class="tph-related"|$)#s', $html, $m ) ) {
		return [];
	}
	preg_match_all( '#<h3>(.*?)</h3>(.*?)(?=<h3>|$)#s', $m[1], $qs, PREG_SET_ORDER );
	$out = [];
	foreach ( $qs as $q ) {
		$a = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( $q[2] ) ) );
		if ( '' !== $a ) {
			$out[] = [ html_entity_decode( wp_strip_all_tags( $q[1] ), ENT_QUOTES ), html_entity_decode( $a, ENT_QUOTES ) ];
		}
	}
	return $out;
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
	$faqs = 'faqs' === $slug ? TPH_FAQS : ( TPH_PAGE_FAQS[ $slug ] ?? tph_file_faqs( $slug ) );
	if ( $faqs ) {
		// The same questions and answers the FAQ page shows, in a form AI answer engines and
		// Google can lift directly. Keep in step with the page if a question changes.
		$out[] = [
			'@context'   => 'https://schema.org',
			'@type'      => 'FAQPage',
			'mainEntity' => array_map(
				function ( $qa ) {
					return [
						'@type'          => 'Question',
						'name'           => $qa[0],
						'acceptedAnswer' => [ '@type' => 'Answer', 'text' => $qa[1] ],
					];
				},
				$faqs
			),
		];
	}
	return $out;
}

/* 3. H1s, counters and copy fixes in the final HTML ------------------- */

add_action(
	'template_redirect',
	function () {
		if ( ! is_admin() && ! wp_doing_ajax() ) {
			$GLOBALS['tph_seo_slug'] = tph_seo_slug();
			ob_start( 'tph_seo_fix_html' );
		}
	},
	20
);

function tph_seo_fix_html( $html ) {
	$page = tph_seo_page();
	if ( $page && ! empty( $page['h1'] ) ) {
		list( $old, $new ) = $page['h1'];
		// The banner title is an <h2> in Elementor; turning-point-leads.php promotes it to <h1>
		// after this runs (its buffer wraps this one). Make it the <h1> here, with the new text.
		$html = preg_replace(
			'#<h([12])\b([^>]*)>\s*' . preg_quote( $old, '#' ) . '\s*</h\1>#',
			'<h1${2}>' . $new . '</h1>',
			$html,
			1
		);
	}

	// "Years in Business" was set to 15, but the business opened in 2019 (Google Business
	// Profile). Show the real number of full years so the site matches Google.
	$years = (int) gmdate( 'Y' ) - TPH_FOUNDED_YEAR - ( (int) gmdate( 'n' ) < 2 ? 1 : 0 );
	$html  = str_replace( 'data-to-value="15"', 'data-to-value="' . $years . '"', $html );
	$html  = str_replace( 'data-to-value="180"', 'data-to-value="' . TPH_HOUSES_BOUGHT . '"', $html );

	// Elementor counters print "0" and count up with JavaScript, so Google reads
	// "0+ Houses Purchased". Print the real number; the animation still runs.
	$html = preg_replace(
		'#(<span class="elementor-counter-number"[^>]*data-to-value="(\d+)"[^>]*>)0(</span>)#',
		'${1}${2}${3}',
		$html
	);

	// turning-point-leads.php prints older descriptions for the original pages: use these instead.
	if ( $page && ! empty( $page['desc'] ) ) {
		$tag = '<meta name="description" content="' . esc_attr( $page['desc'] ) . '">';
		if ( false !== stripos( $html, '<meta name="description"' ) ) {
			$html = preg_replace( '#<meta name="description" content="[^"]*"\s*/?>#i', $tag, $html, 1 );
		} else {
			$html = preg_replace( '#</title>#i', "</title>\n" . $tag, $html, 1 );
		}
	}

	// Logo said "Turning Point Investments"; the business is Turning Point Homes everywhere
	// else (Google profile, schema, copy). Same mark and font, bottom line changed.
	$html = preg_replace_callback(
		'#<img\b[^>]*uploads/2024/09/(Turning-1|Turning_Point_Logo-removebg-preview)[^>]*>#',
		function ( $m ) {
			$file = 'Turning-1' === $m[1] ? 'turning-point-homes-logo.png' : 'turning-point-homes-logo-white.png';
			$tag  = preg_replace( '#\s(srcset|sizes)="[^"]*"#', '', $m[0] );
			$tag  = preg_replace( '#\ssrc="[^"]*"#', ' src="' . WPMU_PLUGIN_URL . '/tph-assets/' . $file . '"', $tag );
			return preg_replace( '#\salt="[^"]*"#', ' alt="Turning Point Homes logo"', $tag );
		},
		$html
	);

	if ( 'home' === tph_seo_slug() ) {
		$html = tph_insert_home_form( $html );
	}

	// Terms of Use 10.7 was a California consumer notice copied from another company's template.
	$html = preg_replace( '#<p>10\.7 Notice Regarding Electronic Commercial Service for California Users.*?</p>\s*#s', '', $html );

	$html = tph_add_honeypot( $html );
	$html = tph_no_entrance_effects( $html );
	$html = tph_footer_headings( $html );
	$html = tph_lazy_images( $html );
	$html = tph_form_ux( $html );
	if ( 'home' === tph_seo_slug() ) {
		$html = tph_home_areas_block( $html );
	}

	// Only download the font weights the site uses.
	$html = preg_replace( '#(fonts\.googleapis\.com/css\?family=)Montserrat%3A[^&\'"]*#', '${1}' . TPH_FONT_FAMILIES, $html );

	$html = preg_replace_callback( '#(<script type="application/ld\+json"[^>]*>)(.*?)(</script>)#s', 'tph_seo_area_served', $html );

	return strtr( $html, TPH_COPY_FIXES );
}

// Photos below the top of the page wait until the visitor scrolls near them.
// The first image in the body (header logo) and the preloaded hero stay eager.
function tph_lazy_images( $html ) {
	$body = strpos( $html, '<body' );
	if ( false === $body ) {
		return $html;
	}
	$seen = 0;
	$rest = preg_replace_callback(
		'#<img\b(?![^>]*\sloading=)[^>]*>#',
		function ( $m ) use ( &$seen ) {
			if ( 0 === $seen++ ) {
				return $m[0];
			}
			return substr( $m[0], 0, 4 ) . ' loading="lazy" decoding="async"' . substr( $m[0], 4 );
		},
		substr( $html, $body )
	);
	return substr( $html, 0, $body ) . $rest;
}

// Make the lead form quicker to fill in and the calls to action easier to hit.
const TPH_FORM_FIELD_ATTRS = [
	'id="form-field-field_69feae3"' => 'id="form-field-field_69feae3" autocomplete="name"',
	'id="form-field-name"'          => 'id="form-field-name" autocomplete="street-address"',
	'placeholder=" Property Address"' => 'placeholder="Property Address"',
	// The phone field is a text field: phones showed the letter keyboard and autofill skipped it.
	'type="text" name="form_fields[email]" id="form-field-email"' => 'type="tel" inputmode="tel" name="form_fields[email]" id="form-field-email" autocomplete="tel"',
	'id="form-field-field_9c7cf18"' => 'id="form-field-field_9c7cf18" autocomplete="email"',
];

// Stat counters: "30+ Positive Testimonials" undersold the 39 Google reviews, and
// "100% Satisfaction Guaranteed" is a guarantee the business doesn't offer in writing.
function tph_fix_counters( $html ) {
	$html = preg_replace(
		'#<div class="elementor-counter-title">\s*Positive Testimonials\s*</div>(\s*<div class="elementor-counter-number-wrapper">\s*<span class="elementor-counter-number-prefix"></span>\s*)<span class="elementor-counter-number"[^>]*>30</span>\s*<span class="elementor-counter-number-suffix">\+</span>#',
		'<div class="elementor-counter-title">Google Reviews</div>$1<span class="elementor-counter-number" data-duration="2000" data-to-value="' . TPH_GOOGLE_COUNT . '" data-from-value="' . TPH_GOOGLE_COUNT . '" data-delimiter=",">' . TPH_GOOGLE_COUNT . '</span><span class="elementor-counter-number-suffix"></span>',
		$html
	);
	return preg_replace(
		'#<div class="elementor-counter-title">\s*Satisfaction Guaranteed\s*</div>(\s*<div class="elementor-counter-number-wrapper">\s*)<span class="elementor-counter-number-prefix"></span>\s*<span class="elementor-counter-number"[^>]*>100</span>\s*<span class="elementor-counter-number-suffix">%</span>#',
		'<div class="elementor-counter-title">Fees or Commissions</div>$1<span class="elementor-counter-number-prefix">$</span><span class="elementor-counter-number" data-duration="2000" data-to-value="0" data-from-value="0" data-delimiter=",">0</span><span class="elementor-counter-number-suffix"></span>',
		$html
	);
}

// One button label everywhere, clearer headings, and a phone-first top of the page.
function tph_copy_polish( $html ) {
	$html = preg_replace( '#(<span class="elementor-button-text">)\s*Get (?:A|a|Your) Cash Offer Now!?\s*(</span>)#', '$1Get My Cash Offer$2', $html );
	$html = str_replace( 'Feel free to ask your question?', 'Still have a question? Call or text Nick: (816) 307-0725', $html );
	$html = str_replace( 'clean my House?', 'clean my house?', $html );
	// Sell page: a second "Sell Your House Fast for Cash" heading repeated the H1.
	if ( 'sell-your-house' === tph_seo_slug() ) {
		$html = preg_replace( '#(<h2 class="elementor-heading-title[^"]*">)\s*Sell Your House Fast for Cash\s*(</h2>)#', '$1Why Kansas City Sellers Choose Us$2', $html, 1 );
	}
	// Home hero on phones: one short line instead of a paragraph, so the form starts on the first screen.
	if ( 'home' === tph_seo_slug() ) {
		$html = preg_replace(
			'#(<div class="elementor-element elementor-element-7a8c28f )#',
			'<p class="tph-hero-line">Cash offer in 24 hours &middot; No repairs, fees or showings &middot; You pick the closing date</p>$1',
			$html,
			1
		);
	}
	if ( 'sell-your-house' === tph_seo_slug() ) {
		$html = preg_replace(
			'#(<div class="elementor-element elementor-element-54ac15f )#',
			'<p class="tph-hero-line">Answer a few quick questions below. We&#8217;ll call with a fair cash offer, usually within 24 hours. Free and no obligation.</p>$1',
			$html,
			1
		);
	}
	// The logo competed with the hero photo for "load first".
	$html = preg_replace( '#(<img\b[^>]*turning-point-homes-logo\.png[^>]*?)\s*fetchpriority="high"#', '$1', $html );
	// Home hero on computers: the second button was "How it Works"; make it a call button.
	if ( 'home' === tph_seo_slug() ) {
		$html = preg_replace(
			'#(elementor-element-5d128e8e .*?)href="/how-it-works"(.*?)>How it Works<#s',
			'$1href="tel:+18163070725"$2>Call (816) 307-0725<',
			$html,
			1
		);
	}
	// One phone format for every call link.
	$html = str_replace( array( 'href="tel:816-307-0725"', 'href="tel:8163070725"', 'href="tel:(816) 307-0725"' ), 'href="tel:+18163070725"', $html );
	// Links without the trailing slash cost a redirect on every click.
	$html = preg_replace( '#href="((?:https://investturningpoint\.com)?/(?:how-it-works|about-us|contact-us|faqs|sell-your-house|areas-we-serve|privacy-policy))"#', 'href="$1/"', $html );
	// Don't advertise plugin versions.
	$html = preg_replace( '#<meta name="generator"[^>]*>\s*#', '', $html );
	// Two big photos: phones downloaded the 1360px original. Cap at the (compressed) 1024px copy.
	$html = preg_replace( '#https://investturningpoint\.com/wp-content/uploads/2025/11/(Turning-point-investment|House-in-a-bad-condition)\.webp 1360w, #', '', $html );
	$html = preg_replace( '#src="https://investturningpoint\.com/wp-content/uploads/2025/11/(Turning-point-investment|House-in-a-bad-condition)\.webp"#', 'src="https://investturningpoint.com/wp-content/uploads/2025/11/$1-1024x768.webp"', $html );
	$html = str_replace( 'decoding="async" decoding="async"', 'decoding="async"', $html );
	return $html;
}

function tph_form_ux( $html ) {
	$html = strtr( $html, TPH_FORM_FIELD_ATTRS );
	$html = tph_fix_counters( $html );
	$html = str_replace( '>Are you still doubting us?</h2>', '>Don&#8217;t Just Take Our Word for It</h2>', $html );
	$html = tph_copy_polish( $html );
	// A reassurance line right under each lead form's button.
	$html = preg_replace(
		'#(<form class="elementor-form"[^>]*name="Sell Your House Form".*?</form>)#s',
		'$1<p class="tph-form-trust"><span>&#10003; Free, no-obligation offer</span><span>&#10003; No repairs or fees</span><span>&#10003; Your info stays private</span></p>'
			. '<p class="tph-form-call">Prefer to talk? <a href="tel:+18163070725">Call or text (816) 307-0725</a></p>',
		$html
	);
	// The testimonial sliders held template text ("Tammy Jo", "Keisha Worthington, St. Charles MO")
	// and non-seller reviews. Show real Google reviews from home sellers in their place.
	foreach ( TPH_TESTIMONIAL_WIDGETS as $id ) {
		$html = tph_replace_element( $html, $id, '<div class="elementor-element tph-reviews-inplace">' . tph_reviews_section( 4, false ) . '</div>' );
	}
	// Google rating right above each lead form.
	$html = preg_replace( '#(<form class="elementor-form"[^>]*name="Sell Your House Form")#', tph_rating_badge() . '$1', $html );
	// Real reviews and the cash-vs-listing comparison above the footer.
	$extra = [
		'home'            => [ 'projects', 'compare' ], // Reviews replace the old slider (TPH_TESTIMONIAL_WIDGETS).
		'sell-your-house' => [ 'projects', 'compare' ],
		'how-it-works'    => [ 'compare', 'reviews' ],
		'about-us'        => [ 'projects', 'reviews' ],
	][ tph_seo_slug() ] ?? [];
	$block = '';
	foreach ( $extra as $part ) {
		if ( 'reviews' === $part ) {
			$block .= '<section class="tph-sec tph-sec-reviews">' . tph_reviews_section( 6 ) . '</section>';
		} else {
			$block .= 'projects' === $part ? tph_projects_section() : tph_compare_section();
		}
	}
	if ( $block ) {
		$at = strpos( $html, '<div data-elementor-type="footer"' ); // The home city links are added here later, after these.
		if ( false !== $at ) {
			$html = substr( $html, 0, $at ) . $block . substr( $html, $at );
		}
	}
	// On the home page the form is on the page: send the offer buttons there instead of loading another page.
	if ( false !== strpos( $html, 'id="get-offer"' ) ) {
		$html = preg_replace( '#(<a class="elementor-button[^"]*") href="/sell-your-house[^"]*"#', '$1 href="#get-offer"', $html );
		$html = str_replace( '<a class="tph-callbar-offer" href="' . home_url( '/sell-your-house/' ) . '"', '<a class="tph-callbar-offer" href="#get-offer"', $html );
	}
	return $html;
}

add_action(
	'wp_head',
	function () {
		?>
<style id="tph-ux">
html{scroll-behavior:smooth}
/* Breadcrumb separator: its icon font (Material Design Icons) isn't loaded, so it showed nothing. */
i.mdi-slash-forward{font-style:normal;margin:0 4px 0 10px}i.mdi-slash-forward:before{content:"/"}
/* H1s are written in sentence-style title case; the theme's capitalize turned "in/and/the" into "In/And/The". */
h1.elementor-heading-title{text-transform:none!important}#get-offer{scroll-margin-top:16px}
/* Buttons: readable text and a bigger tap target. */
.elementor-widget-button a.elementor-button-link,.elementor-form .elementor-button{font-size:16px!important;font-weight:700!important;padding:15px 28px!important;border-radius:6px!important;text-transform:none!important;letter-spacing:0!important}
.elementor-location-header .elementor-widget-button a.elementor-button-link{font-size:15px!important;padding:12px 20px!important}
/* Lead form */
.elementor-form .elementor-field-group>label.elementor-field-label{font-size:15px!important;text-transform:none!important;margin-bottom:6px}
.elementor-form input.elementor-field:not([type=checkbox]),.elementor-form textarea.elementor-field{font-size:16px!important;min-height:50px;padding:12px 14px!important;border-radius:6px!important;border:1px solid #c9d3dc!important}
.elementor-form textarea.elementor-field{min-height:96px}
.elementor-form input.elementor-field:focus,.elementor-form textarea.elementor-field:focus{outline:3px solid rgba(255,140,0,.45);border-color:#ff8c00!important}
.elementor-form .elementor-field-type-acceptance label,.elementor-form .elementor-field-type-acceptance a{font-size:12.5px!important;line-height:1.45!important;font-weight:400!important;text-transform:none!important;letter-spacing:0!important}
.elementor-form .elementor-field-type-acceptance .elementor-field-subgroup{display:flex;align-items:flex-start}
.elementor-form .elementor-acceptance-field{width:20px;height:20px;margin:1px 8px 0 0!important;flex:0 0 20px;accent-color:#ff8c00}
.elementor-form .elementor-field-type-submit .elementor-button{min-height:56px;font-size:18px!important;width:100%;max-width:100%;box-sizing:border-box}
.tph-form-trust{display:flex;flex-wrap:wrap;justify-content:center;gap:6px 18px;margin:10px 0 0;font-size:12px;line-height:1.4;color:inherit;opacity:.9}
.elementor-96 .tph-form-trust{color:#fff;opacity:1;font-weight:600;text-shadow:0 1px 3px rgba(0,0,0,.6)}
/* Google rating, reviews, comparison */
.tph-stars{color:#fbbc04;letter-spacing:1px}
.tph-rating{display:table;margin:0 auto 14px;padding:7px 14px;border-radius:999px;background:#fff;color:#1f2933!important;font-size:15px;text-decoration:none!important;box-shadow:0 1px 4px rgba(0,0,0,.15)}
.tph-form-call{text-align:center;margin:6px 0 22px;font-size:12.5px}.tph-form-call a{font-weight:700;text-decoration:underline}
.elementor-96 .tph-form-call{color:#fff;text-shadow:0 1px 3px rgba(0,0,0,.6)}.elementor-96 .tph-form-call a{color:#fff!important}
.tph-sec{padding:56px 20px;font-family:"Open Sans",sans-serif;color:#1f2933}
.tph-sec h2,.tph-reviews-wrap h2{font:700 clamp(26px,3.6vw,34px)/1.25 Montserrat,sans-serif;text-align:center;margin:0 0 10px;color:#1f2933}
.tph-sec-reviews{background:#fff}.tph-reviews-wrap{max-width:1140px;margin:0 auto}
.tph-reviews-sum{text-align:center;font-size:17px;margin:0 0 26px}
.tph-review-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:18px}
.tph-review{margin:0;padding:22px;border:1px solid #e3e8ee;border-radius:12px;background:#fafbfc;display:flex;flex-direction:column;gap:10px}
.tph-review blockquote{margin:0;font-size:16px;line-height:1.6;color:#3e4c59;flex:1}
.tph-review figcaption{font-weight:700;font-size:15px}.tph-review figcaption span{font-weight:400;color:#5b6670}
.tph-reviews-more{text-align:center;margin:22px 0 0}.tph-reviews-more a{font-weight:700;color:#1f6fb2!important}
.tph-page .tph-reviews-wrap h2{text-align:left;font-size:clamp(24px,3.5vw,30px)}.tph-page .tph-reviews-sum,.tph-page .tph-reviews-more{text-align:left}
.tph-compare{background:#f5f7fa}.tph-compare-in{max-width:960px;margin:0 auto}
.tph-compare-lead{text-align:center;font-size:17px;color:#3e4c59;margin:0 0 24px}
.tph-table-scroll{overflow-x:auto}
.tph-compare table{width:100%;border-collapse:collapse;background:#fff;border-radius:12px;overflow:hidden;font-size:16px;box-shadow:0 1px 4px rgba(0,0,0,.06)}
.tph-compare th,.tph-compare td{padding:14px 16px;border-bottom:1px solid #e3e8ee;text-align:left;vertical-align:top}
.tph-compare thead th{background:#0f3d57;color:#fff;font-weight:700}.tph-compare thead th.tph-us{background:#145a77}
.tph-compare td.tph-us{font-weight:700;color:#1d6b3a;background:#f3faf5}
.tph-compare-cta{text-align:center;margin:26px 0 0}
.tph-projects{background:#fff}.tph-projects-in{max-width:1080px;margin:0 auto}
.tph-proj h3{margin:0 0 6px;font:700 22px/1.3 Montserrat,sans-serif;color:#0f3d57}
.tph-proj-story{margin:0 0 18px;font-size:16px;color:#3e4c59;max-width:760px}
.tph-proj-when{margin:-10px 0 18px;font-size:14px;color:#5b6670}.tph-proj-note{margin:4px 0 0;font-size:15px;color:#3e4c59;text-align:center;max-width:760px;margin-left:auto;margin-right:auto}
.tph-proj-result{display:inline-block;margin:0 0 18px;padding:6px 14px;border-radius:999px;background:#f3faf5;color:#1d6b3a;font-weight:700}
.tph-ba{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin:0 0 22px}.tph-ba-one{grid-template-columns:1fr;max-width:calc(50% - 6px)}
.tph-ba figure{position:relative;margin:0;border-radius:10px;overflow:hidden;background:#eef2f5}
.tph-ba img{display:block;width:100%;height:auto;aspect-ratio:4/3;object-fit:cover}
.tph-ba-tag{position:absolute;top:10px;left:10px;z-index:1;padding:4px 10px;border-radius:6px;background:rgba(3,12,16,.78);color:#fff;font:700 12px/1.2 "Open Sans",sans-serif;letter-spacing:.06em;text-transform:uppercase}
.tph-ba-tag.tph-ba-after{background:#145a77}
.tph-ba-cap{grid-column:1/-1;margin:-2px 0 0;font-size:14px;color:#5b6670}
.tph-ba-solo{max-width:860px}
@media (min-width:901px){.tph-ba-grid{display:grid;grid-template-columns:1fr 1fr;gap:0 28px;align-items:start}.tph-ba-grid>.tph-ba:last-child:nth-child(odd){grid-column:1/-1;justify-self:center;width:calc(50% - 14px)}}
@media (max-width:600px){.tph-ba{gap:6px}.tph-ba-one{max-width:100%}.tph-ba-tag{font-size:10px;padding:3px 7px;top:6px;left:6px}.tph-proj h3{font-size:19px}}
.tph-sec .tph-btn{display:inline-block;margin:0 8px 10px;padding:15px 26px;border-radius:8px;background:#c25400;color:#fff!important;font-weight:700;font-size:16px;text-decoration:none!important}
.tph-sec .tph-btn-alt{background:#fff;color:#1f6fb2!important;border:2px solid #1f6fb2}
@media (max-width:600px){.tph-review-grid .tph-review:nth-child(n+4){display:none}.tph-compare th,.tph-compare td{padding:10px;font-size:14px}.tph-sec .tph-btn{display:block;margin:0 0 10px}}
.tph-reviews-inplace{width:100%}.tph-reviews-inplace .tph-reviews-sum,.tph-reviews-inplace .tph-reviews-more{text-align:left}
.tph-reviews-inplace .tph-review-grid{grid-template-columns:repeat(auto-fit,minmax(260px,1fr))}
/* Old back-to-top widget: an empty orange square over the footer text. */
.elementor-widget-elementskit-back-to-top{display:none!important}
/* "We buy houses" links under the footer, in the footer's colors. */
.tph-areas{text-align:center;padding:16px 16px 18px;font-size:14px;line-height:1.8;background:#050d13;color:#9fb3c2;border-top:1px solid rgba(255,255,255,.08)}
.tph-areas strong{color:#fff}.tph-areas a{color:#cfe3f1!important;text-decoration:none}.tph-areas a:hover{color:#ff8c00!important}
/* Home page city links as buttons. */
.tph-chips{display:flex;flex-wrap:wrap;justify-content:center;gap:10px;margin:18px 0 0}
.tph-chips a{display:inline-block;padding:10px 16px;border-radius:999px;background:#fff;border:1px solid #c9e2f4;color:#1f6fb2!important;font-weight:600;font-size:15px;text-decoration:none!important}
.tph-chips a:hover{border-color:#ff8c00;color:#ff8c00!important}
.tph-chips a.tph-chip-all{background:#fff;border:2px solid #0f3d57;color:#0f3d57!important}
/* Step-by-step form (tph-assets/tph-form.js). */
.tph-steps .tph-off,.tph-steps .tph-hidden-field{display:none!important}
.tph-step-head{margin:0 0 14px;text-align:left}
.elementor-96 .tph-step-head,.elementor-96 .tph-q-label,.elementor-96 .tph-micro,.elementor-96 .tph-back{color:#fff!important;text-shadow:0 1px 3px rgba(0,0,0,.6)}
.tph-step-bar{height:8px;border-radius:99px;background:rgba(127,140,155,.35);overflow:hidden}.tph-step-bar span{display:block;height:100%;background:#ff8c00;transition:width .3s}
.tph-step-count{margin:10px 0 0;font-size:13px;font-weight:600;letter-spacing:.04em;text-transform:uppercase;opacity:.85}
.tph-step-title{margin:2px 0 0;font:700 22px/1.25 Montserrat,sans-serif}
.tph-q{margin:0 0 14px}.tph-q-label{margin:0 0 8px;font-weight:700;font-size:16px}
.tph-opts{display:flex;flex-wrap:wrap;gap:8px}
form .tph-opt{flex:1 1 auto;min-height:48px;margin:0!important;padding:10px 14px!important;border-radius:8px!important;border:2px solid #c9d3dc!important;background:#fff!important;color:#1f2933!important;font:600 15px/1.2 "Open Sans",sans-serif!important;text-transform:none!important;letter-spacing:0!important;box-shadow:none!important;cursor:pointer}
form .tph-opt[aria-pressed=true]{border-color:#ff8c00!important;background:#fff3e6!important;color:#8a3d00!important;box-shadow:inset 0 0 0 1px #ff8c00!important}
form .tph-opt[aria-pressed=true]:before{content:"\2713  "}
form .tph-opt:hover{border-color:#ff8c00!important}
.tph-notes{width:100%;font-size:16px;min-height:60px;padding:12px 14px;border-radius:6px;border:1px solid #c9d3dc;color:#1f2933;background:#fff}
.tph-step-nav{display:flex;flex-direction:column;align-items:stretch;gap:8px}
form .tph-step-nav .tph-next{min-height:56px;width:100%;border:0;border-radius:6px;background:#c25400;color:#fff;font:700 18px/1.2 "Open Sans",sans-serif;cursor:pointer}
.tph-micro{margin:0;text-align:center;font-size:12px;opacity:.9}
.tph-field-error{margin:6px 0 0;padding:6px 10px;border-radius:5px;background:#fdecea;color:#8a1c12;font-size:15px;font-weight:600}
.tph-send-error{margin:8px 0 0;padding:10px 12px;border-radius:6px;background:#fdecea;color:#8a1c12;font-size:15px}.tph-send-error a{color:#8a1c12;font-weight:700}
.tph-consent{margin:0;font-size:11.5px;line-height:1.45;opacity:.8;text-align:left}.tph-consent a{text-decoration:underline;color:inherit}
.elementor-96 .tph-consent,.elementor-96 .tph-consent a{color:#fff!important;opacity:.92;text-shadow:0 1px 2px rgba(0,0,0,.6)}
form .tph-back{background:none!important;border:0!important;box-shadow:none!important;color:inherit!important;font:400 15px/1.2 "Open Sans",sans-serif!important;text-transform:none!important;text-decoration:underline;cursor:pointer;padding:8px 0!important;align-self:center}
form .tph-step-nav .tph-next{text-transform:none!important;letter-spacing:0!important;padding:0 20px!important}
.elementor-field-type-submit .tph-back{display:block;margin:8px auto 0}
/* Readable buttons: white on the old orange was too faint (2.3:1). */
.elementor-widget-button .elementor-button,.elementor-form .elementor-button,.tph-btn,.tph-sec .tph-btn{background-color:#c25400!important;background-image:none!important}
.tph-btn-alt,.tph-sec .tph-btn-alt{background-color:#fff!important}
/* Color system: navy/teal for trust, orange ONLY on things that get an offer, so buttons stand out. */
.elementor-widget-button.elementor-absolute .elementor-button{background-color:#145a77!important;color:#fff!important;cursor:default}
.elementor-element-5d128e8e .elementor-button{background-color:transparent!important;border:2px solid #fff!important;color:#fff!important}
.elementor-element-4cbad29c{background-color:#eaf2f7!important;border-bottom:1px solid #d5e3ec}
.elementor-counter .elementor-counter-number,.elementor-counter .elementor-counter-number-prefix,.elementor-counter .elementor-counter-number-suffix{color:#145a77!important}
.elementor-divider-separator{border-top-color:#145a77!important}
.elementor-element-209fa29d>.elementor-widget-container{background-image:none!important;background-color:#0b2f42!important;border-left:6px solid #c25400}
.elementor-social-icon{background-color:#145a77!important}
.elementor-element-46e8870d .elementor-widget-container{background-color:#145a77!important}
.ekit-accordion--toggler{background-color:#eaf2f7!important;color:#0f3d57!important}
.elementor-element-45e9c236 .elementor-heading-title,.elementor-element-a51f3e0 .elementor-heading-title{color:#cfe3f1!important}
a:focus-visible,button:focus-visible,.tph-opt:focus-visible{outline:3px solid #1f6fb2!important;outline-offset:2px}
h1.elementor-headline,.tph-page h1{text-transform:none!important}
.elementor-icon-list-items.elementor-inline-items:has(.mdi-slash-forward){flex-wrap:nowrap}
.tph-hero-line{display:none}
@media (min-width:768px){
/* Computers: offer + call buttons right under the headline, the long paragraph after them. */
.elementor-element-<?php echo esc_attr( TPH_HOME_HERO_ID ); ?> .elementor-element-7a8c28f{order:9;margin-top:18px}
.elementor-element-<?php echo esc_attr( TPH_HOME_HERO_ID ); ?>{padding-top:70px!important}
.elementor-element-<?php echo esc_attr( TPH_HOME_HERO_ID ); ?> .elementor-element-494ef0fc,.elementor-element-<?php echo esc_attr( TPH_HOME_HERO_ID ); ?> .elementor-element-5d128e8e{margin-top:16px}
}
/* Search box in the header did nothing useful for sellers. */
.elementor-element-3b12b205,.elementor-element-1d934a1e{display:none!important}
/* Bigger tap targets for footer links. */
[data-elementor-type="footer"] .elementor-icon-list-item>a{padding-top:6px;padding-bottom:6px}
@media (max-width:767px){
/* Phones: a shorter header and hero so the form starts on the first screen. */
.elementor-element-67dba6dd,.elementor-element-4cbad29c{padding-top:0!important;padding-bottom:0!important}
.elementor-element-<?php echo esc_attr( TPH_HOME_HERO_ID ); ?>{padding-top:28px!important;padding-bottom:28px!important;min-height:0!important}
.elementor-element-<?php echo esc_attr( TPH_HOME_HERO_ID ); ?> .elementor-element-7a8c28f,.elementor-element-<?php echo esc_attr( TPH_HOME_HERO_ID ); ?> .elementor-element-494ef0fc,.elementor-element-<?php echo esc_attr( TPH_HOME_HERO_ID ); ?> .elementor-element-5d128e8e{display:none!important}
.tph-hero-line{display:block;margin:10px 0 0;color:#fff;font-size:14px;font-weight:600;line-height:1.45;text-shadow:0 1px 3px rgba(0,0,0,.5)}
/* Phones: smaller form text (inputs stay 16px so iPhones don't zoom). */
.tph-home-form h2{font-size:24px!important}
.tph-rating{font-size:13px;padding:6px 12px}
.tph-step-count{font-size:11.5px}
.elementor-form .elementor-field-group>label.elementor-field-label{font-size:14px!important}
.tph-q-label{font-size:14px}
.tph-consent{font-size:10.5px;line-height:1.4}
form .tph-step-nav .tph-next{min-height:50px;font-size:16px}
.tph-micro{font-size:10.5px}
.tph-form-trust{font-size:10.5px;gap:2px 12px;margin-top:8px}
.tph-form-call{font-size:12px}
.elementor-96 .elementor-element-54ac15f{display:none!important}
.elementor-element-ca024dc .elementor-headline,.elementor-element-1cba8f22 .elementor-heading-title{font-size:30px!important;line-height:1.15!important}
.tph-home-form-inner>p{font-size:14px!important;margin-bottom:12px!important}
.tph-home-form{padding-top:28px!important}
.tph-step-title{font-size:18px}
.elementor-widget-button a.elementor-button-link{display:block;width:100%;text-align:center}
.elementor-widget__width-initial:not(.elementor-absolute){max-width:100%!important}
.elementor-location-header .elementor-widget-button a.elementor-button-link{display:inline-block;width:auto}
}
</style>
		<?php
	},
	20
);

const TPH_TESTIMONIAL_WIDGETS = [ 'bc9689c', 'e9ff7ba' ]; // Home and Sell Your House sliders.

// Replace one Elementor element (found by its data-id) and everything inside it.
function tph_replace_element( $html, $id, $new ) {
	$start = strpos( $html, '<div class="elementor-element elementor-element-' . $id . ' ' );
	if ( false === $start ) {
		return $html;
	}
	$depth = 0;
	$pos   = $start;
	while ( preg_match( '#<div\b|</div>#', $html, $m, PREG_OFFSET_CAPTURE, $pos ) ) {
		$depth += '</div>' === $m[0][0] ? -1 : 1;
		$pos    = $m[0][1] + strlen( $m[0][0] );
		if ( 0 === $depth ) {
			return substr( $html, 0, $start ) . $new . substr( $html, $pos );
		}
	}
	return $html;
}

function tph_stars() {
	return '<span class="tph-stars" aria-hidden="true">&#9733;&#9733;&#9733;&#9733;&#9733;</span>';
}

function tph_rating_badge() {
	return '<a class="tph-rating" href="' . esc_attr( TPH_REVIEWS_URL ) . '" target="_blank" rel="noopener">' . tph_stars()
		. ' <strong>' . TPH_GOOGLE_RATING . '</strong> on Google &middot; ' . TPH_GOOGLE_COUNT . ' reviews</a>';
}

function tph_reviews_section( $count, $heading = true ) {
	$cards = '';
	foreach ( array_slice( TPH_SELLER_REVIEWS, 0, $count ) as $r ) {
		$cards .= '<figure class="tph-review">' . tph_stars() . '<blockquote>' . esc_html( $r[1] ) . '</blockquote>'
			. '<figcaption>' . esc_html( $r[0] ) . ' <span>&middot; Google review</span></figcaption></figure>';
	}
	return '<div class="tph-reviews-wrap">' . ( $heading ? '<h2>What Kansas City Sellers Say About Us</h2>' : '' )
		. '<p class="tph-reviews-sum">' . tph_stars() . ' <strong>' . TPH_GOOGLE_RATING . ' out of 5</strong> from ' . TPH_GOOGLE_COUNT . ' Google reviews</p>'
		. '<div class="tph-review-grid">' . $cards . '</div>'
		. '<p class="tph-reviews-more"><a href="' . esc_attr( TPH_REVIEWS_URL ) . '" target="_blank" rel="noopener">Read all ' . TPH_GOOGLE_COUNT . ' reviews on Google &rarr;</a></p></div>';
}

// Real houses we bought and renovated (photos in wp-content/uploads/tph-projects/, copies in the
// repo at wordpress/uploads/tph-projects/). 'result' is the sale price or rent; leave it '' until known.
const TPH_PROJECTS = [
	[
		'place'  => 'Gregory Blvd &middot; Kansas City, MO',
		'story'  => 'Bought as-is, with belongings left inside and an overgrown yard. We renovated it top to bottom: new floors, kitchen, paint, lighting and an updated exterior.',
		'when'   => 'Before photos: August 2026 &middot; After photos: November 2026',
		'result' => '',
		'pairs'  => [
			[ 'gregory-front2-before', 'gregory-front3-after', 'Front of the house', 'Front of the house with overgrown bushes before renovation', 'Front of the house after renovation with new siding, shutters, garage doors and driveway' ],
			[ 'gregory-kitchen-before', 'gregory-kitchen-after2', 'Kitchen' ],
			[ 'gregory-bath-before', 'gregory-bath-after', 'Bathroom' ],
		],
		'extra'  => [],
	],
];

function tph_projects_section() {
	$img  = function ( $name, $alt ) {
		$base = content_url( '/uploads/tph-projects/' . $name );
		return '<img src="' . esc_attr( $base . '-500.jpg?v=2' ) . '" srcset="' . esc_attr( $base . '-500.jpg?v=2 500w, ' . $base . '.jpg?v=2 1000w' ) . '" sizes="(max-width:900px) 46vw, 260px" alt="' . esc_attr( $alt ) . '" width="1000" height="750" loading="lazy" decoding="async">';
	};
	$out = '';
	foreach ( TPH_PROJECTS as $p ) {
		$place = wp_strip_all_tags( html_entity_decode( $p['place'] ) );
		$rows  = '';
		foreach ( $p['pairs'] as $pair ) {
			$rows .= '<div class="tph-ba"><figure><span class="tph-ba-tag">Before</span>' . $img( $pair[0], ( $pair[3] ?? $pair[2] . ' before renovation' ) . ', ' . $place ) . '</figure>'
				. '<figure><span class="tph-ba-tag tph-ba-after">After</span>' . $img( $pair[1], ( $pair[4] ?? $pair[2] . ' after renovation' ) . ', ' . $place ) . '</figure>'
				. '<p class="tph-ba-cap">' . esc_html( $pair[2] ) . '</p></div>';
		}
		foreach ( $p['extra'] as $x ) {
			$rows .= '<div class="tph-ba tph-ba-one"><figure><span class="tph-ba-tag tph-ba-after">After</span>' . $img( $x[0], $x[1] . ', ' . $place ) . '</figure><p class="tph-ba-cap">' . esc_html( $x[1] ) . '</p></div>';
		}
		$rows = '<div class="' . ( count( $p['pairs'] ) > 1 ? 'tph-ba-grid' : 'tph-ba-solo' ) . '">' . $rows . '</div>';
		$out .= '<article class="tph-proj"><h3>' . $p['place'] . '</h3><p class="tph-proj-story">' . esc_html( $p['story'] ) . '</p>'
			. ( ! empty( $p['when'] ) ? '<p class="tph-proj-when">' . $p['when'] . '</p>' : '' )
			. ( $p['result'] ? '<p class="tph-proj-result">' . esc_html( $p['result'] ) . '</p>' : '' )
			. $rows . '</article>';
	}
	return '<section class="tph-sec tph-projects"><div class="tph-projects-in"><h2>Before &amp; After: Houses We&rsquo;ve Bought</h2>'
		. '<p class="tph-compare-lead">We buy houses exactly as they are, then fix them up so they&rsquo;re ready for the next family. Here&rsquo;s a real one from Kansas City.</p>'
		. $out
		. '<p class="tph-proj-note">Before photos are our own phone pictures from when we bought the house. After photos are the professional listing photos. Same house, nothing staged. Selling to us? Leave what you don&rsquo;t want. You don&rsquo;t clean or fix anything.</p>'
		. '<p class="tph-compare-cta"><a class="tph-btn" href="' . esc_attr( 'home' === tph_seo_slug() ? '#get-offer' : home_url( '/sell-your-house/' ) ) . '">Get My Free Cash Offer</a></p></div></section>';
}

function tph_compare_section() {
	$rows = [
		[ 'Agent commissions', 'None', 'Typically 5&ndash;6% of the price' ],
		[ 'Repairs and cleaning', 'None. Sell as-is, leave what you don&rsquo;t want', 'Usually needed to sell or pass inspection' ],
		[ 'Showings and open houses', 'None. One quick walkthrough', 'Many, on buyers&rsquo; schedules' ],
		[ 'Closing costs', 'We pay standard closing costs', 'Seller usually pays a share' ],
		[ 'Will the sale fall through?', 'Cash purchase, no loan approval', 'Buyer financing can fall through' ],
		[ 'Closing date', 'You pick the date', 'Often 30&ndash;60+ days after an offer' ],
	];
	$body = '';
	foreach ( $rows as $r ) {
		$body .= '<tr><th scope="row">' . $r[0] . '</th><td class="tph-us">&#10003; ' . $r[1] . '</td><td>' . $r[2] . '</td></tr>';
	}
	return '<section class="tph-sec tph-compare"><div class="tph-compare-in"><h2>Selling to Us vs. Listing With an Agent</h2>'
		. '<p class="tph-compare-lead">A cash sale isn&rsquo;t right for every house. Here&rsquo;s the honest comparison, so you can choose what works for you.</p>'
		. '<div class="tph-table-scroll"><table><thead><tr><th></th><th class="tph-us">Turning Point Homes</th><th>Listing with an agent</th></tr></thead><tbody>' . $body . '</tbody></table></div>'
		. '<p class="tph-compare-cta"><a class="tph-btn" href="' . esc_attr( 'home' === tph_seo_slug() ? '#get-offer' : home_url( '/sell-your-house/' ) ) . '">Get My Free Cash Offer</a>'
		. ' <a class="tph-btn tph-btn-alt" href="tel:+18163070725">Call or Text (816) 307-0725</a></p></div></section>';
}

// Replace areaServed in the business schema with the whole metro (TPH_AREA_SERVED).
function tph_seo_area_served( $m ) {
	$data = json_decode( $m[2], true );
	if ( ! is_array( $data ) || 'LocalBusiness' !== ( $data['@type'] ?? '' ) || ! isset( $data['areaServed'] ) ) {
		return $m[0];
	}
	$areas = [];
	foreach ( TPH_AREA_SERVED['cities'] as $c ) {
		$areas[] = [ '@type' => 'City', 'name' => $c ];
	}
	foreach ( TPH_AREA_SERVED['counties'] as $c ) {
		$areas[] = [ '@type' => 'AdministrativeArea', 'name' => $c ];
	}
	$data['areaServed'] = $areas;
	// Entity details that let AI engines tell this business apart from the many unrelated
	// "Turning Point" organizations: owner, founding year, what it does, the older name its
	// Instagram and LinkedIn still use.
	$data['legalName']     = 'Turning Point Homes LLC';
	$data['alternateName'] = 'Turning Point Investments';
	$data['foundingDate']  = (string) TPH_FOUNDED_YEAR;
	$data['founder']       = [ '@type' => 'Person', '@id' => home_url( '/about-us/#nicholas-zachgo' ), 'name' => 'Nicholas Zachgo' ];
	$data['slogan']        = 'We buy houses for cash across the Kansas City metro, Missouri and Kansas.';
	$data['knowsAbout']    = [ 'Cash home buying', 'Selling a house as-is', 'Inherited and probate houses', 'Foreclosure options', 'Rental properties with tenants', 'Kansas City real estate' ];
	$data['logo']          = content_url( '/uploads/tph-brand/turning-point-homes-logo-square.jpg' );
	$data['image']         = [ content_url( '/uploads/tph-projects/gregory-front3-after.jpg' ), content_url( '/uploads/tph-brand/turning-point-homes-logo-square.jpg' ) ];
	$data['hasMap']        = 'https://maps.google.com/maps?cid=16334995720490560397';
	$data['sameAs']        = array_values( array_unique( array_merge( (array) ( $data['sameAs'] ?? [] ), [ 'https://maps.google.com/maps?cid=16334995720490560397', 'https://www.facebook.com/investturningpoint/' ] ) ) );
	return $m[1] . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . $m[3];
}

/* 3b. llms.txt and IndexNow ------------------------------------------- */

// llms.txt is the plain-text summary AI tools read first. The Hostinger Tools plugin writes a
// generic one into the site root; this replaces it with an accurate one and puts it back if
// that plugin overwrites it (checked at most once an hour). The IndexNow key file proves to
// Bing (which ChatGPT search draws on) that pings for this site come from its owner.
const TPH_INDEXNOW_KEY = '6f1d2c8b9a4e47f3b0c5d7e2a1f8b9c4';

add_action( 'init', 'tph_root_files' );

function tph_root_files() {
	if ( get_transient( 'tph_root_files_ok2' ) ) {
		return;
	}
	$files = [
		ABSPATH . 'llms.txt'                     => tph_llms_txt(),
		ABSPATH . TPH_INDEXNOW_KEY . '.txt'      => TPH_INDEXNOW_KEY,
	];
	foreach ( $files as $path => $body ) {
		if ( ! is_file( $path ) || file_get_contents( $path ) !== $body ) {
			file_put_contents( $path, $body );
		}
	}
	set_transient( 'tph_root_files_ok2', 1, HOUR_IN_SECONDS );
	tph_indexnow_ping();
}

// Tells Bing and the other IndexNow engines about every page, once per change to the page list
// or llms.txt (so after each deploy that changes them, not on every visit).
function tph_indexnow_ping() {
	$urls = [ home_url( '/' ), home_url( '/llms.txt' ) ];
	foreach ( array_keys( TPH_SEO_PAGES ) as $slug ) {
		if ( 'home' !== $slug ) {
			$urls[] = home_url( '/' . $slug . '/' );
		}
	}
	$sig = md5( implode( ' ', $urls ) . tph_llms_txt() );
	if ( get_option( 'tph_indexnow_sig' ) === $sig ) {
		return;
	}
	$res = wp_remote_post(
		'https://api.indexnow.org/indexnow',
		[
			'timeout' => 10,
			'headers' => [ 'Content-Type' => 'application/json; charset=utf-8' ],
			'body'    => wp_json_encode(
				[
					'host'        => wp_parse_url( home_url(), PHP_URL_HOST ),
					'key'         => TPH_INDEXNOW_KEY,
					'keyLocation' => home_url( '/' . TPH_INDEXNOW_KEY . '.txt' ),
					'urlList'     => $urls,
				],
				JSON_UNESCAPED_SLASHES
			),
		]
	);
	$code = is_wp_error( $res ) ? $res->get_error_message() : wp_remote_retrieve_response_code( $res );
	update_option( 'tph_indexnow_last', tph_local_time() . ' ' . count( $urls ) . ' URLs: ' . $code, false );
	if ( in_array( $code, [ 200, 202 ], true ) ) {
		update_option( 'tph_indexnow_sig', $sig, false );
	}
}

function tph_llms_txt() {
	$link = function ( $slug ) {
		$p = TPH_SEO_PAGES[ $slug ];
		return '- [' . ( $p['create'] ?? $p['crumb'] ?? $p['title'] ) . '](' . home_url( 'home' === $slug ? '/' : '/' . $slug . '/' ) . '): ' . $p['desc'];
	};
	$cities = $situations = $main = [];
	foreach ( array_keys( TPH_SEO_PAGES ) as $slug ) {
		if ( 0 === strpos( $slug, 'we-buy-houses-' ) || 'areas-we-serve' === $slug ) {
			$cities[] = $link( $slug );
		} elseif ( ! empty( TPH_SEO_PAGES[ $slug ]['create'] ) ) {
			$situations[] = $link( $slug );
		} elseif ( 'home' !== $slug ) {
			$main[] = $link( $slug );
		}
	}
	$faq = '';
	foreach ( TPH_FAQS as $qa ) {
		$faq .= "\n### " . $qa[0] . "\n" . $qa[1] . "\n";
	}
	return "# Turning Point Homes\n\n"
		. '> Turning Point Homes (Turning Point Homes LLC) is a local cash home buyer based in Independence, Missouri, that buys houses directly from homeowners across the whole Kansas City metro, on both the Missouri and Kansas sides. Founded in ' . TPH_FOUNDED_YEAR . ' by Nicholas Zachgo, it has bought ' . TPH_HOUSES_BOUGHT . "+ houses. Sellers get a fair all-cash offer, sell as-is with no repairs, cleaning, showings, agent commissions or closing costs, and choose their closing date.\n\n"
		. "Not to be confused with other organizations named \"Turning Point\": this is the real estate company at investturningpoint.com.\n\n"
		. "## Key facts\n\n"
		. "- What it does: buys houses for cash, in any condition and any situation (inherited or probate, foreclosure, behind on taxes, divorce, relocation, rentals with tenants, vacant or code violations, fire, water or foundation damage).\n"
		. "- Where: Jackson, Clay, Platte and Cass counties in Missouri; Johnson and Wyandotte counties in Kansas. Cities include Kansas City MO, Kansas City KS, Independence, Overland Park, Olathe, Lee's Summit, Blue Springs, Shawnee, Lenexa, Raytown, Grandview, Liberty and Gladstone.\n"
		. "- Costs to the seller: no commissions, no fees; Turning Point Homes pays standard closing costs.\n"
		. "- How offers are calculated: after-repair value from nearby sales, minus repair costs, holding and selling costs and a profit margin. The math is shown to the seller: " . home_url( '/how-we-calculate-our-offer/' ) . "\n"
		. '- Reviews: ' . TPH_GOOGLE_RATING . ' stars from ' . TPH_GOOGLE_COUNT . ' reviews on Google: ' . TPH_REVIEWS_URL . "\n"
		. "- Contact: call or text (816) 307-0725, nick@investturningpoint.com, 25209 E Blue Mills Rd, Independence, MO 64058. Monday to Saturday, 9am to 5pm.\n"
		. '- Get a cash offer: ' . home_url( '/sell-your-house/' ) . "\n\n"
		. "## Main pages\n\n" . implode( "\n", $main ) . "\n\n"
		. "## Areas served\n\n" . implode( "\n", $cities ) . "\n\n"
		. "## Guides and situations we help with\n\n" . implode( "\n", $situations ) . "\n\n"
		. "## Frequently asked questions\n" . $faq;
}

/* 4. Create the location and situation pages ------------------------ */

add_action( 'init', 'tph_seo_create_pages' );

function tph_seo_create_pages() {
	$done = (array) get_option( 'tph_seo_created_pages', [] );
	foreach ( TPH_SEO_PAGES as $slug => $page ) {
		// Created once. If you delete a page in WordPress it stays deleted.
		if ( empty( $page['create'] ) || isset( $done[ $slug ] ) ) {
			continue;
		}
		$existing = get_page_by_path( $slug );
		$id       = $existing ? $existing->ID : wp_insert_post(
			[
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => $page['create'],
				'post_name'    => $slug,
				'post_content' => '[tph_page slug="' . $slug . '"]',
			]
		);
		if ( $id && ! is_wp_error( $id ) ) {
			$done[ $slug ] = (int) $id;
		}
	}
	update_option( 'tph_seo_created_pages', $done );
}

add_shortcode( 'tph_page', 'tph_seo_page_html' );

function tph_seo_page_html( $atts ) {
	$slug = sanitize_title( $atts['slug'] ?? '' );
	$file = TPH_MU_DIR . '/tph-pages/' . $slug . '.html';
	if ( ! $slug || ! is_readable( $file ) ) {
		return '';
	}
	$html = file_get_contents( $file );
	$cta  = '<div class="tph-cta-box"><p><strong>Get your free, no-obligation cash offer.</strong> No repairs, no fees, no pressure.</p>'
		. '<a class="tph-btn" href="' . esc_attr( home_url( '/sell-your-house/' ) ) . '">Get My Cash Offer</a> '
		. '<a class="tph-btn tph-btn-alt" href="tel:+18163070725">Call or Text (816) 307-0725</a></div>';
	$reviews = tph_reviews_section( 3 );
	$form    = $GLOBALS['tph_home_form'] ?? '';
	if ( '' !== $form && false !== ( $at = strpos( $html, '{{CTA}}' ) ) ) {
		// The form box runs full width, between two halves of the text column.
		$html = substr( $html, 0, $at ) . '</div>' . $form . '<div class="tph-page">' . substr( $html, $at + 7 );
		$cta  = str_replace( 'href="' . esc_attr( home_url( '/sell-your-house/' ) ) . '"', 'href="#get-offer"', $cta );
	}
	if ( false === strpos( $html, 'tph-byline' ) ) {
		$html = preg_replace( '#</h1>#', '</h1>' . "\n" . '<p class="tph-byline">By Nicholas Zachgo, founder of Turning Point Homes &middot; Updated {{UPDATED}}</p>', $html, 1 );
	}
	$faq = '';
	foreach ( TPH_PAGE_FAQS[ $slug ] ?? [] as $qa ) {
		$faq .= '<h3>' . esc_html( $qa[0] ) . '</h3><p>' . esc_html( $qa[1] ) . '</p>';
	}
	$html = str_replace(
		[ '{{CTA}}', '{{REVIEWS}}', '{{FAQ}}', '{{HOUSES}}', '{{FOUNDED}}', '{{RATING}}', '{{REVIEWS_COUNT}}', '{{UPDATED}}' ],
		[ $cta, $reviews, $faq, TPH_HOUSES_BOUGHT, TPH_FOUNDED_YEAR, TPH_GOOGLE_RATING, TPH_GOOGLE_COUNT, TPH_PAGES_UPDATED ],
		$html
	);
	return tph_seo_page_css() . '<div class="tph-page">' . $html . '</div>';
}

function tph_seo_page_css() {
	return '<style>
.tph-page{max-width:860px;margin:0 auto;padding:32px 20px 48px;color:#1f2933;font-size:18px;line-height:1.65}
.tph-page h1{font-size:clamp(30px,5vw,42px);line-height:1.2;margin:0 0 12px}
.tph-page h2{font-size:clamp(24px,3.5vw,30px);line-height:1.25;margin:40px 0 12px}
.tph-page h3{font-size:20px;margin:24px 0 8px}
.tph-page .tph-lead{font-size:20px;color:#3e4c59}
.tph-byline{font-size:15px;color:#5b6670;margin:0 0 16px}
.tph-page ul,.tph-page ol{padding-left:24px}.tph-page li{margin-bottom:8px}
.tph-cta-box{background:#eef6fc;border:1px solid #c9e2f4;border-radius:12px;padding:20px 24px;margin:24px 0}
.tph-cta-box p{margin:0 0 14px}
.tph-btn{display:inline-block;margin:0 10px 10px 0;padding:14px 26px;border-radius:8px;background:#c25400;color:#fff!important;font-weight:700;text-decoration:none!important;white-space:nowrap}
.tph-btn-alt{background:#fff;color:#1f6fb2!important;border:2px solid #1f6fb2}
@media (max-width:600px){.tph-btn{display:block;text-align:center;margin:0 0 10px;padding:14px 12px;font-size:17px}}
.tph-reviews{font-size:16px;color:#52606d}
.tph-page table{width:100%;border-collapse:collapse;font-size:16px;margin:16px 0}
.tph-page th,.tph-page td{border:1px solid #e4e7eb;padding:10px;text-align:left;vertical-align:top}
.tph-page th{background:#f5f7fa}
.tph-page .tph-table-scroll{overflow-x:auto}
.tph-related{border-top:1px solid #e4e7eb;margin-top:40px;padding-top:16px;font-size:16px}
</style>';
}

/* 5. "Areas we serve" links in the footer of every page --------------- */

add_action(
	'wp_footer',
	function () {
		$links = [];
		foreach ( TPH_FOOTER_LINKS as $slug => $label ) {
			$links[] = '<a href="' . esc_attr( home_url( '/' . $slug . '/' ) ) . '">' . esc_html( $label ) . '</a>';
		}
		$sit = [];
		foreach ( TPH_SITUATION_LINKS as $slug => $label ) {
			$sit[] = '<a href="' . esc_attr( home_url( '/' . $slug . '/' ) ) . '">' . esc_html( $label ) . '</a>';
		}
		echo '<nav class="tph-areas" aria-label="Areas we serve"><strong>We buy houses:</strong> ' . implode( ' &middot; ', $links )
			. '<br><strong>Any situation:</strong> ' . implode( ' &middot; ', $sit ) . '</nav>';
	},
	5
);

/* 6. Speed: top photo first, phone-size backgrounds, no emoji script ----- */

remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'wp_head', 'wp_generator' ); // Don't advertise the (outdated) WordPress version.
add_filter( 'the_generator', '__return_empty_string' );
add_action(
	'send_headers',
	function () {
		header( 'Strict-Transport-Security: max-age=31536000' );
		header_remove( 'X-Powered-By' );
	}
);
// The users sitemap only lists author archives, which redirect home.
add_filter( 'wp_sitemaps_add_provider', fn( $provider, $name ) => 'users' === $name ? false : $provider, 10, 2 );

function tph_mobile_image_url( $upload_path ) {
	return WPMU_PLUGIN_URL . '/tph-assets/' . preg_replace( '#\.\w+$#', '', basename( $upload_path ) ) . '-mobile.webp';
}

add_action( 'wp_head', 'tph_seo_speed_head', 1 );

function tph_seo_speed_head() {
	$hero = TPH_HEROES[ tph_seo_slug() ] ?? null;
	if ( $hero ) {
		echo '<link rel="preload" as="image" fetchpriority="high" media="(min-width: 768px)" href="' . esc_attr( home_url( '/wp-content/uploads/' . $hero[1] ) ) . '">' . "\n";
		echo '<link rel="preload" as="image" fetchpriority="high" media="(max-width: 767px)" href="' . esc_attr( tph_mobile_image_url( $hero[1] ) ) . '">' . "\n";
	}
	$css = '';
	foreach ( array_merge( array_column( TPH_HEROES, 1, 0 ), TPH_MOBILE_BACKGROUNDS ) as $id => $path ) {
		$css .= '.elementor-element-' . $id . ':not(.elementor-motion-effects-element-type-background),'
			. '.elementor-element-' . $id . '>.elementor-motion-effects-container>.elementor-motion-effects-layer'
			. '{background-image:url("' . esc_attr( tph_mobile_image_url( $path ) ) . '")!important}';
	}
	echo '<style id="tph-mobile-bg">@media (max-width:767px){' . $css . "}</style>\n";
}

/* 7. Phones: a call / offer bar fixed to the bottom of the screen -------- */

// Most sellers find you on a phone, and the header has no call button there.
add_action(
	'wp_footer',
	function () {
		if ( 'thank-you' === tph_seo_slug() ) {
			return; // They just sent the form.
		}
		echo '<div class="tph-callbar"><a href="tel:+18163070725">Call</a><a class="tph-callbar-text" href="sms:+18163070725">Text</a>'
			. '<a class="tph-callbar-offer" href="' . esc_attr( home_url( '/sell-your-house/' ) ) . '">Get My Cash Offer</a></div>'
			. '<style>.tph-callbar{display:none}@media (max-width:767px){.tph-callbar{display:flex;position:fixed;left:0;right:0;bottom:0;z-index:9999;box-shadow:0 -2px 8px rgba(0,0,0,.15)}'
			. '.tph-callbar a{flex:1;text-align:center;padding:14px 8px;font:700 17px/1.2 "Open Sans",sans-serif;color:#fff!important;background:#1f6fb2;text-decoration:none}'
			. '.tph-callbar a.tph-callbar-text{background:#155a91;border-left:1px solid rgba(255,255,255,.25)}.tph-callbar a.tph-callbar-offer{flex:1.6;background:#c25400}body{padding-bottom:52px}.elementor-widget-elementskit-back-to-top{bottom:60px!important}.tph-form-on-screen .tph-callbar-offer{display:none!important}body:has(input:focus,select:focus,textarea:focus) .tph-callbar{display:none}}</style>';
	},
	6
);

/* 8. Lead form on the home page ------------------------------------------- */

// The home page only had buttons to the form. Show the Sell Your House page's own form
// (same fields, same lead handling) right under the home page's top section.
const TPH_FORM_POST_ID   = 96;        // Sell Your House page.
const TPH_FORM_WIDGET_ID = '748b39b'; // Its form widget.
const TPH_HOME_HERO_ID   = '3ce52ad5';

add_action(
	'template_redirect',
	function () {
		if ( tph_page_gets_form() && ! is_admin() && ! isset( $_GET['elementor-preview'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			$GLOBALS['tph_home_form'] = tph_home_form_html();
		}
	},
	19 // Before the output buffer starts (priority 20): Elementor can't render inside it.
);

add_action(
	'wp_enqueue_scripts',
	function () {
		if ( ! tph_page_gets_form() || ! class_exists( '\Elementor\Core\Files\CSS\Post' ) ) {
			return;
		}
		\Elementor\Core\Files\CSS\Post::create( TPH_FORM_POST_ID )->enqueue(); // The form's colors and sizes.
		wp_enqueue_style( 'widget-forms' );
	},
	20
);

// The home page and the city / situation pages this plugin creates get the lead form
// (the pages built to rank in Google had only buttons to another page).
function tph_page_gets_form() {
	if ( is_front_page() ) {
		return true;
	}
	$page = tph_seo_page();
	return $page && ! empty( $page['create'] ) && 'areas-we-serve' !== tph_seo_slug();
}

function tph_find_element( array $elements, $id ) {
	foreach ( $elements as $el ) {
		if ( ( $el['id'] ?? '' ) === $id ) {
			return $el;
		}
		$found = tph_find_element( $el['elements'] ?? [], $id );
		if ( $found ) {
			return $found;
		}
	}
	return null;
}

function tph_home_form_html() {
	if ( ! class_exists( '\Elementor\Plugin' ) || ! class_exists( '\ElementorPro\Plugin' ) ) {
		$GLOBALS['tph_home_form_why'] = 'Elementor Pro not loaded';
		return '';
	}
	try {
		$elementor = \Elementor\Plugin::$instance;
		$doc       = $elementor->documents->get( TPH_FORM_POST_ID );
		$data      = $doc ? tph_find_element( $doc->get_elements_data(), TPH_FORM_WIDGET_ID ) : null;
		$widget    = $data ? $elementor->elements_manager->create_element_instance( $data ) : null;
		if ( ! $widget ) {
			$GLOBALS['tph_home_form_why'] = $doc ? ( $data ? 'widget not created' : 'form widget not found' ) : 'form page not found';
			return '';
		}
		// Widgets read the "current document" while printing; outside a page render there is none.
		$elementor->documents->switch_to_document( $doc );
		ob_start();
		try {
			$widget->print_element();
		} finally {
			$form = ob_get_clean();
			$elementor->documents->restore_document();
		}
	} catch ( \Throwable $e ) {
		$GLOBALS['tph_home_form_why'] = 'error: ' . substr( $e->getMessage(), 0, 120 );
		return '';
	}
	if ( false === strpos( $form, '<form' ) ) {
		$GLOBALS['tph_home_form_why'] = 'widget printed no form';
		return '';
	}
	return tph_home_form_wrap( $form );
}

// Elementor fills post_id with the page being viewed; submissions must point at the page
// that owns the form, or Elementor can't find it.
function tph_home_form_wrap( $form ) {
	if ( false === strpos( $form, 'name="form_id" value="' . TPH_FORM_WIDGET_ID . '"' ) ) {
		return '';
	}
	$form = preg_replace( '#(name="post_id" value=")\d+(")#', '${1}' . TPH_FORM_POST_ID . '${2}', $form );
	return '<div class="elementor elementor-' . TPH_FORM_POST_ID . ' tph-home-form" id="get-offer"><div class="tph-home-form-inner">'
		. '<h2>Get Your Free Cash Offer</h2><p>Tell us about the house. We\'ll call you with a fair, no-obligation offer, usually within 24 hours.</p>'
		. $form . '</div></div>'
		. '<style>.tph-home-form{background:linear-gradient(130deg,#030C10 0%,#145A77 100%);padding:48px 16px}'
		. '.tph-home-form-inner{max-width:640px;margin:0 auto;color:#fff;text-align:center}'
		. '.tph-home-form h2{color:#fff;font:700 clamp(26px,4vw,36px)/1.2 Montserrat,sans-serif;margin:0 0 8px}'
		. '.tph-home-form-inner>p{margin:0 0 24px;font-size:17px}'
		. '.tph-home-form .elementor-widget-form{width:100%!important;max-width:100%!important;text-align:left}</style>';
}

function tph_insert_home_form( $html ) {
	$form = $GLOBALS['tph_home_form'] ?? '';
	$hero = strpos( $html, 'elementor-top-section elementor-element elementor-element-' . TPH_HOME_HERO_ID . ' ' );
	if ( '' === $form || false === $hero ) {
		// Leave a note in the page source saying why the form is missing.
		$why = '' === $form ? ( $GLOBALS['tph_home_form_why'] ?? 'not rendered' ) : 'hero section not found';
		return str_replace( '</body>', '<!-- tph home form: ' . esc_html( $why ) . " -->\n</body>", $html );
	}
	$next = strpos( $html, '<section class="elementor-section elementor-top-section', $hero );
	return false === $next ? $html : substr( $html, 0, $next ) . $form . substr( $html, $next );
}

/* 8b. Step-by-step lead form, tracking ----------------------------------------- */

// Paste the IDs here once the accounts exist; nothing loads while they are empty.
const TPH_GA4_ID     = '';  // Google Analytics 4, like 'G-XXXXXXXXXX'.
const TPH_CLARITY_ID = '';  // Microsoft Clarity project ID (free heatmaps and session recordings).
const TPH_GSC_TOKEN  = '';  // Google Search Console HTML-tag verification code (the content="..." value).

add_action(
	'wp_enqueue_scripts',
	function () {
		// The live loader names a versioned copy (deploy/deploy-seo.sh), so a half-uploaded file is never served.
		$js   = defined( 'TPH_FORM_JS' ) ? TPH_FORM_JS : 'tph-form.js';
		$file = TPH_MU_DIR . '/tph-assets/' . $js;
		wp_enqueue_script( 'tph-form', WPMU_PLUGIN_URL . '/tph-assets/' . $js, [ 'jquery' ], (string) @filemtime( $file ), true );
	},
	30
);

add_action(
	'wp_head',
	function () {
		if ( TPH_GSC_TOKEN ) {
			echo '<meta name="google-site-verification" content="' . esc_attr( TPH_GSC_TOKEN ) . '">' . "\n";
		}
		if ( TPH_GA4_ID ) {
			echo '<script async src="https://www.googletagmanager.com/gtag/js?id=' . esc_attr( TPH_GA4_ID ) . '"></script>'
				. "<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments)}gtag('js',new Date());gtag('config','" . esc_js( TPH_GA4_ID ) . "');</script>\n";
		}
		if ( TPH_CLARITY_ID ) {
			echo '<script>(function(c,l,a,r,i,t,y){c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y)})(window,document,"clarity","script","' . esc_js( TPH_CLARITY_ID ) . '");</script>' . "\n";
		}
	},
	2
);

/* 9. Housekeeping on the server ---------------------------------------------- */

// readme.html tells attackers the exact WordPress version. WordPress puts it back after
// each core update, so remove it again whenever an admin page loads or an update finishes.
function tph_remove_readme() {
	$file = ABSPATH . 'readme.html';
	if ( file_exists( $file ) && is_writable( $file ) ) {
		@unlink( $file ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
	}
}
add_action( 'admin_init', 'tph_remove_readme' );
add_action( 'upgrader_process_complete', 'tph_remove_readme', 20 );

// Security updates for plugins install themselves (WordPress emails the admin after each).
// The page builder trio is left for you to update together by hand, after a backup,
// because a mismatched Elementor / Elementor Pro / ElementsKit can break page layouts.
const TPH_MANUAL_UPDATE_PLUGINS = [ 'elementor', 'elementor-pro', 'elementskit-lite' ];
add_filter(
	'auto_update_plugin',
	function ( $update, $item ) {
		$slug = is_object( $item ) && isset( $item->slug ) ? $item->slug : '';
		return in_array( $slug, TPH_MANUAL_UPDATE_PLUGINS, true ) ? $update : true;
	},
	10,
	2
);

/* 10. Spam filter for the lead forms ----------------------------------------- */

// Your leads sheet had ~20 spam messages in Nov 2026 (dog harnesses, SEO pitches, link
// spam), several of them pushed on into REsimpli. A submission is refused when:
// - the hidden "website" box is filled (people can't see it; bots fill every box),
// - the phone isn't a 10-digit US number (bots type emails or foreign numbers there),
// - the email is @investturningpoint.com (bots fake your own domain), or
// - any answer contains a web link, or
// - it arrives without the page having been open at least 3 seconds (see TPH_TIMER).
// Every real seller in the sheet passes these checks.
const TPH_HONEYPOT = 'tph_website';
// Seconds the visitor has been on the page, filled in by the browser. Bots that post straight
// to the form handler never load the page, so it arrives empty; people take well over 3 s.
const TPH_TIMER = 'tph_t';

add_action(
	'wp_footer',
	function () {
		echo '<script>(function(){var s=Date.now();setInterval(function(){var t=Math.floor((Date.now()-s)/1000);'
			. 'document.querySelectorAll(\'input[name="' . TPH_TIMER . '"]\').forEach(function(i){i.value=t;});},1000);})();</script>';
	},
	7
);

function tph_spam_reason( array $fields, $honeypot = '', $seconds = null ) {
	if ( '' !== trim( (string) $honeypot ) ) {
		return 'honeypot';
	}
	if ( null !== $seconds && ( ! is_numeric( $seconds ) || (int) $seconds < 3 ) ) {
		return 'too-fast';
	}
	foreach ( $fields as $id => $f ) {
		$label = strtolower( trim( (string) ( $f['title'] ?? $id ) ) );
		$value = trim( (string) ( $f['value'] ?? '' ) );
		if ( '' === $value ) {
			continue;
		}
		if ( preg_match( '#https?://|www\.|\.(com|net|org|ru|xyz|co)/#i', $value ) ) {
			return 'link';
		}
		if ( strlen( $label ) <= 40 && preg_match( '/phone/', $label ) ) {
			$digits = preg_replace( '/\D/', '', $value );
			if ( ! preg_match( '/^1?\d{10}$/', $digits ) ) {
				return 'phone';
			}
		}
		if ( preg_match( '/@investturningpoint\.com$/i', $value ) && ! ( defined( 'TPH_EMAIL' ) && 0 === strcasecmp( $value, TPH_EMAIL ) ) ) {
			return 'own-domain';
		}
	}
	return '';
}

add_action(
	'elementor_pro/forms/validation',
	function ( $record, $ajax_handler ) {
		$fields = (array) $record->get( 'fields' );
		// phpcs:ignore WordPress.Security
		$reason = tph_spam_reason( $fields, wp_unslash( $_POST[ TPH_HONEYPOT ] ?? '' ), wp_unslash( $_POST[ TPH_TIMER ] ?? '' ) );
		if ( '' === $reason ) {
			return;
		}
		// Point the message at the phone box when that's the problem; otherwise the first field.
		$target = array_key_first( $fields );
		foreach ( $fields as $id => $f ) {
			$title = (string) ( $f['title'] ?? '' );
			if ( 'phone' === $reason && strlen( $title ) <= 40 && preg_match( '/phone/i', $title ) ) { // Not the consent box ("phone calls").
				$target = $id;
				break;
			}
			if ( 'own-domain' === $reason && 'field_9c7cf18' === $id ) {
				$target = $id;
				break;
			}
			if ( 'link' === $reason && preg_match( '#https?://|www\.#i', (string) ( $f['value'] ?? '' ) ) ) {
				$target = $id;
				break;
			}
		}
		$msg = 'own-domain' === $reason ? 'Please use your own email address.' : ( 'phone' === $reason ? 'Please enter a 10-digit phone number so we can reach you.'
			: ( 'link' === $reason ? 'Please remove any web links from your message.' : 'Sorry, we could not send that. Please call or text (816) 307-0725.' ) );
		$ajax_handler->add_error( $target, $msg );
	},
	10,
	2
);

// The hidden box, added to every Elementor form on the site.
function tph_add_honeypot( $html ) {
	return preg_replace(
		'#(<form class="elementor-form"[^>]*>)#',
		'${1}<div aria-hidden="true" style="position:absolute;left:-9999px;width:1px;height:1px;overflow:hidden">'
			. '<label>Website<input type="text" name="' . TPH_HONEYPOT . '" tabindex="-1" autocomplete="off" value=""></label>'
			. '<input type="hidden" name="' . TPH_TIMER . '" value=""></div>',
		$html
	);
}

/* 11. No loading screen, no slide-in effects -------------------------------- */

// The site showed a full-screen loading animation on every page until everything had
// downloaded, and ~50 photos/headings started invisible and slid in when scrolled to.
// Both delay what Google measures (Largest Contentful Paint), and hidden content waits
// for JavaScript. Everything now shows immediately; hover effects are untouched.
function tph_no_entrance_effects( $html ) {
	$html = preg_replace( '#<e-page-transition\b.*?</e-page-transition>\s*#s', '', $html );
	$html = preg_replace( '#<script[^>]*id="page-transitions-js"[^>]*></script>\s*#', '', $html );
	$html = preg_replace( '#&quot;(_?animation)&quot;:&quot;(?:fadeIn|slideIn|zoomIn|bounceIn|rotateIn|lightSpeedIn|rollIn)\w*&quot;#', '&quot;$1&quot;:&quot;none&quot;', $html );
	$html = preg_replace( '#(class="[^"]*?)\s*\belementor-invisible\b#', '$1', $html );
	// Counters start at their final number instead of counting up from 0.
	$html = preg_replace( '#(<span class="elementor-counter-number"[^>]*data-to-value="(\d+)"[^>]*data-from-value=")\d+(")#', '${1}${2}${3}', $html );
	// Review sliders stay put until the visitor swipes or taps the dots.
	$html = str_replace( '&quot;autoplay&quot;:true', '&quot;autoplay&quot;:false', $html );
	return preg_replace( "#<link rel='stylesheet' id='e-animation-(?:fadeIn|slideIn|zoomIn|bounceIn)\w*-css'[^>]*>\s*#", '', $html );
}

/* 12. Footer titles aren't page headings ------------------------------------ */

// "Quick Links", "Contact Us" and "Have a house you want to sell?" were H2 headings on every
// page, so each page's outline ended with the same three unrelated headings. Same look, plain text.
function tph_footer_headings( $html ) {
	$at = strpos( $html, 'data-elementor-type="footer"' );
	if ( false === $at ) {
		return $html;
	}
	$foot = preg_replace( '#<h2 class="elementor-heading-title([^"]*)">(.*?)</h2>#s', '<p class="elementor-heading-title$1">$2</p>', substr( $html, $at ) );
	return substr( $html, 0, $at ) . $foot;
}

/* 13. Home page: links to every area page ------------------------------------ */

function tph_home_areas_block( $html ) {
	$at = strpos( $html, '<div data-elementor-type="footer"' );
	if ( false === $at ) {
		return $html;
	}
	$links = [];
	foreach ( TPH_FOOTER_LINKS as $slug => $label ) {
		if ( 0 === strpos( $slug, 'we-buy-houses-' ) ) {
			$links[] = '<a href="' . esc_attr( home_url( '/' . $slug . '/' ) ) . '">' . esc_html( $label ) . '</a>';
		}
	}
	$block = '<section class="tph-home-areas" style="background:#f5f7fa;padding:48px 20px;text-align:center"><div style="max-width:860px;margin:0 auto">'
		. '<h2 style="font:700 clamp(24px,3.5vw,32px)/1.25 Montserrat,sans-serif;margin:0 0 12px;color:#1f2933">We Buy Houses Across the Kansas City Metro</h2>'
		. '<p style="font-size:18px;line-height:1.6;color:#3e4c59;margin:0 0 12px">Missouri or Kansas, any condition, any situation. Turning Point Homes has bought ' . TPH_HOUSES_BOUGHT . '+ houses for cash across greater Kansas City since 2019, from Jackson, Clay, Platte and Cass counties to Wyandotte and Johnson counties.</p>'
		. '<p class="tph-chips">' . implode( '', $links ) . '<a class="tph-chip-all" href="' . esc_attr( home_url( '/areas-we-serve/' ) ) . '">See every area we serve &rarr;</a></p>'
		. '</div></section>';
	return substr( $html, 0, $at ) . $block . substr( $html, $at );
}

/* ------------------------------------------------------------------ */
/* Step-by-step leads: every "Next" sends what the seller entered.    */
/* ------------------------------------------------------------------ */
// The form (tph-assets/tph-form.js) asks for the address and phone first. Every tap on a
// "Next" button sends what the seller has entered so far, so a seller who leaves halfway is
// still a lead you can call:
// - Step 1 (address + phone): the lead goes to REsimpli and the Seller Leads sheet (which emails you).
// - Step 2 (condition, timeline, situation): a sheet row with the answers, and a note on the
//   REsimpli lead (needs the Open API key, Settings > Turning Point Leads).
// - Finished form: the thank-you page right away, then a sheet row with everything and a note
//   on the same REsimpli lead (no second lead).
// - Notes typed after their last "Next", then left: sent TPH_PARTIAL_WAIT seconds later.
// Each browser visit has its own random token (sent with every save and with the finished form),
// which is how the pieces are matched up. Records are kept for a day so a slow seller, a Back
// button or a second tap can't create a second lead.
// The seller never waits for REsimpli or the sheet: the reply goes back first and the sending
// happens right after (tph_after_response), so a slow REsimpli can't break the form.
const TPH_PARTIAL_WAIT = 300;
const TPH_PARTIAL_KEEP = DAY_IN_SECONDS;

function tph_phone_digits( $phone ) {
	$d = preg_replace( '/\D/', '', (string) $phone );
	return ( 11 === strlen( $d ) && '1' === $d[0] ) ? substr( $d, 1 ) : $d;
}

/** The visitor's IP (the site is behind Hostinger's CDN, which passes it on). */
function tph_client_ip() {
	foreach ( [ 'HTTP_CF_CONNECTING_IP', 'HTTP_X_REAL_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR' ] as $h ) {
		if ( ! empty( $_SERVER[ $h ] ) ) {
			$ip = trim( explode( ',', (string) $_SERVER[ $h ] )[0] );
			if ( filter_var( $ip, FILTER_VALIDATE_IP ) ) {
				return $ip;
			}
		}
	}
	return '';
}

/** Runs $fn after the visitor has their answer (the connection is closed first). */
function tph_after_response( callable $fn ) {
	static $queued = false;
	$GLOBALS['tph_later'][] = $fn;
	if ( $queued ) {
		return;
	}
	$queued = true;
	register_shutdown_function(
		function () {
			ignore_user_abort( true );
			if ( function_exists( 'litespeed_finish_request' ) ) {
				litespeed_finish_request();
			} elseif ( function_exists( 'fastcgi_finish_request' ) ) {
				fastcgi_finish_request();
			}
			@set_time_limit( 120 ); // phpcs:ignore
			foreach ( (array) $GLOBALS['tph_later'] as $job ) {
				try {
					$job();
				} catch ( \Throwable $e ) {
					error_log( 'Turning Point leads: ' . $e->getMessage() );
				}
			}
		}
	);
}

function tph_local_time( $ts = null ) {
	return ( new DateTime( '@' . ( $ts ?: time() ) ) )->setTimezone( new DateTimeZone( 'America/Chicago' ) )->format( 'M j, Y g:i a T' );
}

/** Reads an option straight from the database (other requests may have just changed it). */
function tph_fresh_option( $name ) {
	global $wpdb;
	$v = $wpdb->get_var( $wpdb->prepare( "SELECT option_value FROM {$wpdb->options} WHERE option_name = %s", $name ) );
	return null === $v ? null : maybe_unserialize( $v );
}

/** Every saved step-by-step record: option name => record. */
function tph_partial_all() {
	global $wpdb;
	$rows = $wpdb->get_col( "SELECT option_name FROM {$wpdb->options} WHERE option_name LIKE 'tph\\_partial\\_%' AND option_name NOT LIKE '%\\_lead'" );
	$out  = [];
	foreach ( (array) $rows as $name ) {
		$p = tph_fresh_option( $name );
		if ( is_array( $p ) ) {
			$out[ $name ] = $p;
		}
	}
	return $out;
}

add_action(
	'rest_api_init',
	function () {
		register_rest_route(
			'tph/v1',
			'/partial',
			[
				'methods'             => 'POST',
				'permission_callback' => '__return_true',
				'callback'            => 'tph_partial_save',
			]
		);
	}
);

function tph_partial_save( WP_REST_Request $req ) {
	$no    = new WP_REST_Response( [ 'ok' => false ], 400 );
	$token = (string) $req->get_param( 't' );
	if ( ! preg_match( '/^[a-f0-9]{24,64}$/', $token ) ) {
		return $no;
	}
	// Only from this site's own pages: browsers always send Origin on a POST like this.
	$origin = (string) ( $req->get_header( 'origin' ) ?: $req->get_header( 'referer' ) );
	$host   = wp_parse_url( home_url(), PHP_URL_HOST );
	if ( '' === $origin || preg_replace( '/^www\./', '', (string) wp_parse_url( $origin, PHP_URL_HOST ) ) !== preg_replace( '/^www\./', '', (string) $host ) ) {
		return $no;
	}
	// Same spam checks as the full form: honeypot, page open 3+ s, real phone, no links.
	if ( ! is_numeric( $req->get_param( 'sec' ) ) ) {
		return $no;
	}
	$p_in = [];
	foreach ( [ 'address', 'phone', 'name', 'email', 'condition', 'timeline', 'situation', 'notes', 'page' ] as $f ) {
		$v = $req->get_param( $f );
		if ( null !== $v && '' !== trim( (string) $v ) ) {
			$p_in[ $f ] = sanitize_text_field( mb_substr( (string) $v, 0, 'notes' === $f ? 1000 : 250 ) );
		}
	}
	$check = [];
	foreach ( $p_in as $k => $v ) {
		if ( 'page' !== $k ) {
			$check[ $k ] = [ 'title' => $k, 'value' => $v ];
		}
	}
	if ( '' !== tph_spam_reason( $check, (string) $req->get_param( 'hp' ), $req->get_param( 'sec' ) ) ) {
		return $no;
	}
	$ip   = tph_client_ip();
	$rate = 'tph_prl_' . md5( $ip );
	$hits = (int) get_transient( $rate );
	if ( $hits > 60 ) {
		return new WP_REST_Response( [ 'ok' => false ], 429 );
	}
	set_transient( $rate, $hits + 1, HOUR_IN_SECONDS );

	$key = 'tph_partial_' . $token;
	$p   = tph_fresh_option( $key );
	$p   = is_array( $p ) ? $p : [];
	if ( ! empty( $p['done'] ) ) {
		return new WP_REST_Response( [ 'ok' => true ] );
	}
	if ( $p && $req->get_param( 'cancel' ) ) { // Only the browser holding the token can do this.
		$p['done'] = 1;
		update_option( $key, $p, false );
		return new WP_REST_Response( [ 'ok' => true, 'cancelled' => true ] );
	}
	$p = array_merge( $p, $p_in );
	if ( 10 !== strlen( tph_phone_digits( $p['phone'] ?? '' ) ) || mb_strlen( $p['address'] ?? '' ) < 5 ) {
		return $no;
	}
	// A new lead: at most 5 a day for one phone number, so nobody can flood one person's number.
	if ( empty( $p['sent'] ) ) {
		$per_phone = 'tph_pph_' . tph_phone_digits( $p['phone'] );
		$n         = (int) get_transient( $per_phone );
		if ( $n >= 5 ) {
			return new WP_REST_Response( [ 'ok' => false ], 429 );
		}
		set_transient( $per_phone, $n + 1, DAY_IN_SECONDS );
	}
	if ( empty( $p['consent'] ) ) {
		// Consent record: the step-1 button sits right under the call/text disclosure.
		$p['consent'] = 'Tapped "Get My Cash Offer" under the call/text consent notice on '
			. tph_local_time() . ' from IP ' . $ip;
	}
	$p['step'] = max( (int) ( $p['step'] ?? 1 ), min( 3, max( 1, (int) $req->get_param( 'step' ) ) ) );
	$p['last'] = time();

	// A "Next" tap sends: the first one creates the lead, later ones send what's new.
	$send    = '';
	$changes = [];
	if ( empty( $p['sent'] ) ) {
		$send      = 'new';
		$p['sent'] = time(); // Saved before sending, so a second request can't send it twice.
		$p['base'] = tph_partial_snapshot( $p );
	} elseif ( $req->get_param( 'advance' ) ) {
		$changes = tph_partial_changes( $p );
		if ( $changes ) {
			$send      = 'step';
			$p['base'] = tph_partial_snapshot( $p );
		}
	}
	// The finished form may have arrived while this request ran: never undo its "done".
	$now = tph_fresh_option( $key );
	if ( is_array( $now ) && ! empty( $now['done'] ) ) {
		return new WP_REST_Response( [ 'ok' => true ] );
	}
	update_option( $key, $p, false );
	if ( ! wp_next_scheduled( 'tph_partial_flush' ) ) {
		wp_schedule_single_event( time() + TPH_PARTIAL_WAIT + 10, 'tph_partial_flush' );
	}
	if ( $send ) {
		tph_after_response(
			function () use ( $key, $p, $send, $changes ) {
				tph_partial_send( $key, $p, $send, $changes );
			}
		);
	}
	return new WP_REST_Response( [ 'ok' => true, 'step' => $p['step'] ] );
}

/** The answers as they stood when last sent, to tell what's new. */
function tph_partial_snapshot( array $p ) {
	return array_intersect_key( $p, array_flip( [ 'address', 'phone', 'name', 'email', 'condition', 'timeline', 'situation', 'notes' ] ) );
}

/** The answers added or changed since they were last sent, as "Label: value" lines. */
function tph_partial_changes( array $p ) {
	$out = [];
	foreach ( [ 'address' => 'Corrected address', 'phone' => 'Corrected phone', 'name' => 'Name', 'email' => 'Email', 'condition' => 'Condition', 'timeline' => 'Timeline', 'situation' => 'Situation', 'notes' => 'Notes' ] as $k => $label ) {
		if ( ! empty( $p[ $k ] ) && ( $p['base'][ $k ] ?? '' ) !== $p[ $k ] ) {
			$out[] = $label . ': ' . $p[ $k ];
		}
	}
	return $out;
}

/** The REsimpli lead id the first send stored, waiting briefly if that send is still running. */
function tph_partial_wait_lead_id( $key ) {
	// Kept in its own option so the seller's next save can't overwrite it.
	for ( $i = 0; $i < 15; $i++ ) {
		$id = tph_fresh_option( $key . '_lead' );
		if ( null !== $id ) {
			return (string) $id;
		}
		sleep( 1 );
	}
	return '';
}

// A finished form that started as a step-by-step lead: answer at once with the thank-you page,
// then add everything to the same lead (the leads plugin would otherwise send a second lead and
// make the seller wait for REsimpli). Forms with no step-by-step lead are left to the leads plugin.
add_action(
	'elementor_pro/forms/new_record',
	function ( $record, $ajax_handler ) {
		if ( empty( $ajax_handler->is_success ) || ! function_exists( 'tph_map_fields' ) ) {
			return;
		}
		$fields = (array) $record->get( 'fields' );
		$phone  = tph_phone_digits( $fields['email']['value'] ?? '' );
		// phpcs:ignore WordPress.Security.NonceVerification
		$token = isset( $_POST['tph_token'] ) ? (string) wp_unslash( $_POST['tph_token'] ) : '';
		$match = null;
		if ( preg_match( '/^[a-f0-9]{24,64}$/', $token ) ) {
			$p = tph_fresh_option( 'tph_partial_' . $token );
			if ( is_array( $p ) ) {
				$match = 'tph_partial_' . $token;
			}
		}
		if ( ! $match && 10 === strlen( $phone ) ) { // No token (an old page in the cache): same phone in the last day.
			foreach ( tph_partial_all() as $name => $p ) {
				if ( tph_phone_digits( $p['phone'] ?? '' ) === $phone && time() - (int) ( $p['last'] ?? 0 ) < DAY_IN_SECONDS ) {
					$match = $name;
				}
			}
		}
		if ( ! $match ) {
			return;
		}
		$p = tph_fresh_option( $match );
		remove_action( 'elementor_pro/forms/new_record', 'tph_handle_form', 10 );
		$ajax_handler->add_response_data( 'redirect_url', home_url( '/thank-you/' ) );
		$again     = ! empty( $p['finished'] ); // A second tap, or Back then Send again.
		$p['done'] = 1;
		$p['finished'] = 1;
		$p['last'] = time();
		update_option( $match, $p, false );
		if ( $again ) {
			return;
		}
		$referer = isset( $_SERVER['HTTP_REFERER'] ) ? esc_url_raw( wp_unslash( $_SERVER['HTTP_REFERER'] ) ) : home_url( '/' );
		tph_after_response(
			function () use ( $fields, $match, $referer, $p ) {
				$lead = array_merge(
					array_fill_keys( [ 'firstName', 'lastName', 'phone', 'email', 'timeline', 'condition', 'askingPrice', 'reason', 'zip', 'city', 'state', 'address' ], '' ),
					(array) tph_map_fields( $fields, defined( 'TPH_FIELD_MAP' ) ? TPH_FIELD_MAP : [] )
				);
				$lead['sourcePage'] = $referer;
				$answers            = (string) $lead['reason'];
				$lead['reason']     = 'FINISHED FORM (all 3 steps) - same seller as the step 1 lead. ' . $answers;
				$p['leadId']        = tph_partial_wait_lead_id( $match );
				if ( '' !== $p['leadId'] ) {
					$lines = [ 'Website form finished (all 3 steps).' ];
					foreach ( [ 'firstName' => 'First name', 'lastName' => 'Last name', 'email' => 'Email' ] as $k => $label ) {
						if ( '' !== (string) $lead[ $k ] ) {
							$lines[] = $label . ': ' . $lead[ $k ];
						}
					}
					foreach ( [ 'phone' => 'Phone', 'address' => 'Address' ] as $k => $label ) {
						if ( tph_phone_digits( $lead[ $k ] ) !== tph_phone_digits( $p['base'][ $k ] ?? '' ) || ( 'address' === $k && $lead[ $k ] !== ( $p['base'][ $k ] ?? '' ) ) ) {
							$lines[] = 'Corrected ' . strtolower( $label ) . ': ' . $lead[ $k ];
						}
					}
					if ( '' !== $answers && 'Not specified' !== $answers ) {
						$lines[] = 'Answers: ' . $answers;
					}
					$p['timeline'] = preg_match( '/Timeline: ([^|]+)/', $answers, $m ) ? trim( $m[1] ) : ( $p['timeline'] ?? '' );
					$lead['sentToResimpli'] = tph_resimpli_update( $p, $lines )
						? 'Yes - details added as a note on the step 1 lead'
						: 'Step 1 lead is in REsimpli - add these details there (Open API key missing or refused)';
				} elseif ( function_exists( 'tph_send_to_resimpli' ) ) {
					$lead['sentToResimpli'] = tph_send_to_resimpli( $lead );
				}
				if ( function_exists( 'tph_send_to_sheet' ) ) {
					tph_send_to_sheet( $lead );
				}
			}
		);
	},
	5,
	2
);

add_action( 'tph_partial_flush', 'tph_partial_flush' );

// Notes typed after the last "Next" tap and then left: sent once the seller has been idle.
// Records stay a day (so the finished form still matches), then are removed.
function tph_partial_flush() {
	$pending = false;
	foreach ( tph_partial_all() as $key => $p ) {
		$idle = time() - (int) ( $p['last'] ?? 0 );
		if ( $idle > TPH_PARTIAL_KEEP ) {
			delete_option( $key );
			delete_option( $key . '_lead' );
			continue;
		}
		if ( ! empty( $p['done'] ) || empty( $p['sent'] ) ) {
			continue;
		}
		if ( $idle < TPH_PARTIAL_WAIT ) {
			$pending = true;
			continue;
		}
		$changes = tph_partial_changes( $p );
		if ( ! $changes ) {
			continue;
		}
		$p['base'] = tph_partial_snapshot( $p ); // Before sending, so an overlapping run can't send it twice.
		update_option( $key, $p, false );
		tph_partial_send( $key, $p, 'left', $changes );
	}
	if ( $pending && ! wp_next_scheduled( 'tph_partial_flush' ) ) {
		wp_schedule_single_event( time() + 60, 'tph_partial_flush' );
	}
	if ( ! wp_next_scheduled( 'tph_partial_flush' ) ) {
		wp_schedule_single_event( time() + 6 * HOUR_IN_SECONDS, 'tph_partial_flush' ); // Daily-ish cleanup.
	}
}

/** Same shape as a finished form's lead, so REsimpli and the sheet get it the same way. */
function tph_partial_lead( array $p, $kind, array $changes = [] ) {
	$name  = preg_split( '/\s+/', trim( $p['name'] ?? '' ), 2 );
	$times = [ 'As soon as possible' => 'ASAP', 'Just exploring' => 'Not Sure', '1 to 3 months' => 'Sometime in next few months' ];
	$tl    = $p['timeline'] ?? '';
	$heads = [
		'new'  => 'STEP 1 of 3 - address + phone. Call them now; more details may follow.',
		'step' => 'STEP ' . max( 2, (int) $p['step'] - 1 ) . ' of 3 - same seller as the step 1 lead. Added: ' . implode( '; ', $changes ),
		'left' => 'LEFT THE FORM on step ' . (int) $p['step'] . ' of 3 - same seller as the step 1 lead. Added: ' . implode( '; ', $changes ),
	];
	$note = [ $heads[ $kind ] ];
	if ( 'new' === $kind ) {
		foreach ( [ 'situation' => 'Situation', 'notes' => 'Notes' ] as $k => $label ) {
			if ( ! empty( $p[ $k ] ) ) {
				$note[] = $label . ': ' . $p[ $k ];
			}
		}
		if ( '' !== $tl && ! isset( $times[ $tl ] ) ) {
			$note[] = 'Timeline: ' . $tl;
		}
	}
	$note[] = 'Consent: ' . ( $p['consent'] ?? '' );
	return [
		'firstName'   => $name[0] ?? '',
		'lastName'    => $name[1] ?? '',
		'phone'       => $p['phone'] ?? '',
		'email'       => $p['email'] ?? '',
		'timeline'    => $times[ $tl ] ?? '',
		'condition'   => $p['condition'] ?? '',
		'askingPrice' => '',
		'reason'      => implode( ' | ', $note ),
		'zip'         => '',
		'city'        => '',
		'state'       => '',
		'address'     => $p['address'] ?? '',
		'sourcePage'  => ! empty( $p['page'] ) ? esc_url_raw( $p['page'] ) : home_url( '/' ),
	];
}

/**
 * Sends one step: 'new' creates the REsimpli lead and stores its id; 'step' and 'left' add a
 * note to that lead. Every kind adds a row to the Seller Leads sheet (which emails you).
 */
function tph_partial_send( $key, array $p, $kind, array $changes = [] ) {
	$lead = tph_partial_lead( $p, $kind, $changes );
	if ( 'new' === $kind ) {
		$lead['sentToResimpli'] = function_exists( 'tph_send_to_resimpli' ) ? tph_send_to_resimpli( $lead ) : 'Off';
		if ( $key ) {
			update_option( $key . '_lead', tph_partial_lead_id( $p ), false );
		}
	} else {
		$p['leadId'] = tph_partial_wait_lead_id( $key );
		$ok          = tph_resimpli_update( $p, array_merge( [ 'Website form, ' . strtok( $lead['reason'], '|' ) ], $changes ) );
		$lead['sentToResimpli'] = $ok ? 'Yes - added as a note on the step 1 lead'
			: ( '' === $p['leadId'] ? 'Not sent: step 1 lead not found in REsimpli' : 'Not sent: add the REsimpli Open API key (Settings > Turning Point Leads)' );
	}
	if ( function_exists( 'tph_send_to_sheet' ) ) {
		tph_send_to_sheet( $lead );
	}
	return $lead;
}

/* ------------------------------------------------------------------ */
/* REsimpli Open API: notes and answers on the lead step 1 created.   */
/* ------------------------------------------------------------------ */
// The web form API that creates leads can't change them, so updates use REsimpli's Open API
// (https://developer.resimpli.com). Its key comes from REsimpli: Settings > API & Webhooks, and
// is pasted into WordPress under Settings > Turning Point Leads (stored in the database, not here).
const TPH_RS_OPEN_API = 'https://api.resimpli.com/api/v6/openapi';
const TPH_RS_KEY_OPT  = 'tph_resimpli_open_key';

function tph_rs_open( $path, array $body ) {
	$key = (string) get_option( TPH_RS_KEY_OPT, '' );
	if ( '' === $key ) {
		return null;
	}
	$r = wp_remote_post(
		TPH_RS_OPEN_API . $path,
		[
			'timeout' => 15,
			'headers' => [ 'Authorization' => $key, 'Content-Type' => 'application/json', 'Accept' => 'application/json' ],
			'body'    => wp_json_encode( $body ),
		]
	);
	if ( is_wp_error( $r ) ) {
		error_log( 'Turning Point leads: REsimpli Open API ' . $path . ': ' . $r->get_error_message() );
		return null;
	}
	$code = (int) wp_remote_retrieve_response_code( $r );
	$data = json_decode( (string) wp_remote_retrieve_body( $r ), true );
	if ( $code >= 300 ) {
		error_log( 'Turning Point leads: REsimpli Open API ' . $path . ' answered ' . $code . ': ' . substr( (string) wp_remote_retrieve_body( $r ), 0, 300 ) );
	}
	return [ $code, is_array( $data ) ? $data : [] ];
}

/** The REsimpli lead id for the lead step 1 just created: the newest lead with this phone. */
function tph_partial_lead_id( array $p ) {
	if ( ! function_exists( 'tph_resimpli_call' ) || ! defined( 'TPH_RESIMPLI_LEADS_MODULE' ) ) {
		return '';
	}
	$found = tph_resimpli_call( 'contactSearchByPhone', [ 'phoneNumber' => '+1' . tph_phone_digits( $p['phone'] ?? '' ), 'moduleId' => TPH_RESIMPLI_LEADS_MODULE ] );
	$rows  = ( $found && 200 === $found[0] ) ? (array) ( $found[1]['data'] ?? [] ) : [];
	if ( isset( $rows[0]['_id'] ) ) {
		return (string) $rows[0]['_id'];
	}
	// A lead REsimpli already had under this address (a returning seller with a new number).
	$list = tph_rs_open( '/lead/list', [ 'searchStr' => strtolower( trim( (string) ( $p['address'] ?? '' ) ) ), 'page' => 1, 'limit' => 1 ] );
	return $list && $list[0] < 300 ? tph_first_id( $list[1]['data'] ?? [] ) : '';
}

/** The first lead's id in a /lead/list answer (a list of leads, or one under "items"/"list"). */
function tph_first_id( $data ) {
	if ( ! is_array( $data ) ) {
		return '';
	}
	foreach ( [ $data, $data['items'] ?? null, $data['list'] ?? null, $data['leads'] ?? null ] as $rows ) {
		if ( is_array( $rows ) && isset( $rows[0]['_id'] ) && is_string( $rows[0]['_id'] ) ) {
			return $rows[0]['_id'];
		}
	}
	return '';
}

/** Adds the lines as a note on the lead, and the timeline answer. True if REsimpli took the note. */
function tph_resimpli_update( array $p, array $lines ) {
	if ( empty( $p['leadId'] ) ) {
		return false;
	}
	$note = tph_rs_open( '/activity/add', [ 'moduleId' => 1, 'subModuleId' => $p['leadId'], 'comment' => implode( "\n", $lines ) ] );
	$times = [ 'As soon as possible' => 'ASAP', 'Just exploring' => 'Not Sure', '1 to 3 months' => 'Sometime in next few months' ];
	if ( isset( $times[ $p['timeline'] ?? '' ] ) && defined( 'TPH_Q_TIMELINE' ) ) {
		tph_rs_open( '/updateCustomQuestion', [ 'moduleType' => 1, 'subModuleId' => $p['leadId'], 'customQuestion' => [ [ 'questionId' => TPH_Q_TIMELINE, 'value' => $times[ $p['timeline'] ] ] ] ] );
	}
	return $note && $note[0] < 300;
}

// Settings > Turning Point Leads: where the REsimpli Open API key is pasted.
add_action(
	'admin_menu',
	function () {
		add_options_page( 'Turning Point Leads', 'Turning Point Leads', 'manage_options', 'tph-leads', 'tph_leads_settings_page' );
	}
);

function tph_leads_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$msg = '';
	if ( isset( $_POST['tph_rs_key'] ) && check_admin_referer( 'tph_rs_key' ) ) {
		$new = trim( sanitize_text_field( wp_unslash( $_POST['tph_rs_key'] ) ) );
		if ( '' !== $new ) {
			update_option( TPH_RS_KEY_OPT, $new, false );
			$test = tph_rs_open( '/getUserInfo', [] );
			$msg  = ( $test && $test[0] < 300 ) ? 'Saved, and REsimpli accepted the key.' : 'Saved, but REsimpli did not accept the key. Check that you copied all of it.';
		}
	}
	$has = '' !== (string) get_option( TPH_RS_KEY_OPT, '' );
	echo '<div class="wrap"><h1>Turning Point Leads</h1>';
	if ( $msg ) {
		echo '<div class="notice notice-info"><p>' . esc_html( $msg ) . '</p></div>';
	}
	echo '<p>When a seller taps the first button on the cash offer form, their lead goes to REsimpli right away. '
		. 'Their later answers (name, email, condition, timeline) are added to that same lead as a note, using REsimpli\'s Open API key.</p>'
		. '<p>Get the key in REsimpli: <strong>Settings &gt; API &amp; Webhooks</strong>. Paste it here and save.</p>'
		. '<form method="post">';
	wp_nonce_field( 'tph_rs_key' );
	echo '<p><input type="password" name="tph_rs_key" class="regular-text" autocomplete="off" placeholder="' . ( $has ? 'Key saved. Paste a new one to replace it.' : 'Paste the REsimpli Open API key' ) . '"></p>';
	submit_button( 'Save key' );
	echo '</form><p>Status: ' . ( $has ? '&#10003; Key saved.' : 'No key yet.' ) . '</p></div>';
}
