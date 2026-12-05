<?php
/**
 * Demo content used by the one-click importer.
 *
 * @package wp-santana
 */

defined( 'ABSPATH' ) || exit;

/**
 * Build a paragraph block.
 *
 * @param string $text Paragraph text.
 * @return string
 */
function wp_santana_demo_p( $text ) {
	return "<!-- wp:paragraph -->\n<p>" . esc_html( $text ) . "</p>\n<!-- /wp:paragraph -->\n\n";
}

/**
 * Build a heading block.
 *
 * @param string $text Heading text.
 * @return string
 */
function wp_santana_demo_h( $text ) {
	return "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">" . esc_html( $text ) . "</h2>\n<!-- /wp:heading -->\n\n";
}

/**
 * Demo posts.
 *
 * @return array[]
 */
function wp_santana_demo_posts() {
	return array(
		array(
			'slug'     => 'gulf-coast-market-outlook',
			'title'    => 'Gulf Coast Market Outlook & Florida Valuation Trends',
			'category' => array( 'market-advisory', 'Market Advisory' ),
			'image'    => 'beach-houses.jpg',
			'excerpt'  => 'An in-depth analysis of migration patterns, discretionary capital influx, and inventory forecasts across our central and coastal corridors.',
			'content'  => wp_santana_demo_p( "Florida's Gulf Coast continues to draw buyers from across the country, and the corridor from St. Petersburg to Bradenton and the barrier islands sits at the center of that movement. Here is what we are watching as we head into the new year." )
				. wp_santana_demo_h( 'Migration and demand' )
				. wp_santana_demo_p( 'Relocation from the Northeast and Midwest remains steady, with many buyers now arriving with proceeds from a primary-home sale. That equity changes the conversation: fewer contingencies, more cash offers, and a sharper focus on long-term value rather than monthly payment alone.' )
				. wp_santana_demo_h( 'Inventory by segment' )
				. wp_santana_demo_p( 'Waterfront and estate-acreage homes remain tightly held, while newer construction inland offers more choice. Condominium inventory on the islands is shifting as associations complete reserve studies and structural work, which creates opportunity for well-prepared buyers.' )
				. wp_santana_demo_h( 'What it means for you' )
				. wp_santana_demo_p( 'Buyers should arrive pre-approved and ready to move on the right property. Sellers should price with discipline and present the home beautifully — the best-prepared listings still command premium attention. Call 941-226-9664 for a private valuation or a tailored market briefing.' ),
		),
		array(
			'slug'     => 'architectural-renaissance-coastal-florida',
			'title'    => 'The Architectural Renaissance in Coastal Florida',
			'category' => array( 'architecture-design', 'Architecture & Design' ),
			'image'    => 'modern-home.jpg',
			'excerpt'  => 'Exploring how modern Mediterranean lines, organic minimalism, and climate-resilient engineering are shaping our finest private residences.',
			'content'  => wp_santana_demo_p( 'Coastal Florida architecture is in the middle of a quiet renaissance. Clean Mediterranean lines, natural materials, and resilient engineering are coming together in homes that feel both timeless and ready for the decades ahead.' )
				. wp_santana_demo_h( 'Modern Mediterranean' )
				. wp_santana_demo_p( "Arched openings, smooth stucco, and terracotta accents are being reinterpreted with larger glazing and simpler detailing. The result honors the region's Spanish-Mediterranean heritage while opening every room to light and water views." )
				. wp_santana_demo_h( 'Organic minimalism' )
				. wp_santana_demo_p( 'White oak, limestone, and linen textures soften pared-back interiors. Owners are choosing fewer, better pieces and letting the landscape do the talking.' )
				. wp_santana_demo_h( 'Built to endure' )
				. wp_santana_demo_p( "Impact glazing, elevated foundations, and standby power are now expected in premier residences. Thoughtful design integrates them so seamlessly that resilience becomes part of the home's beauty, not a compromise." ),
		),
		array(
			'slug'     => 'preparing-your-estate-for-discerning-buyers',
			'title'    => 'Preparing Your Estate for Discerning Buyers',
			'category' => array( 'seller-advice', 'Seller Advice' ),
			'image'    => 'journal-kitchen.jpg',
			'excerpt'  => 'From staging architecture to curating cinematic video walk-throughs, how to position premier properties for exceptional returns.',
			'content'  => wp_santana_demo_p( 'Discerning buyers notice everything. Preparing an estate for market is about removing every reason to hesitate and giving every reason to imagine a life in the home.' )
				. wp_santana_demo_h( 'Edit, repair, refresh' )
				. wp_santana_demo_p( 'Start with a pre-listing inspection and resolve small items before they become negotiation points. Fresh paint, clean grout, serviced pool equipment, and trimmed landscaping signal a home that has been cared for.' )
				. wp_santana_demo_h( 'Stage the architecture' )
				. wp_santana_demo_p( 'Staging should highlight volume, light, and flow — not personal collections. We clear sightlines to the water, balance furniture to the scale of each room, and add a few warm touches that photograph beautifully.' )
				. wp_santana_demo_h( 'Tell the story on film' )
				. wp_santana_demo_p( 'Architectural photography, twilight images, and a cinematic video walk-through let out-of-state buyers experience the property before they fly in. Ready to prepare your home? Call Ruth at 941-226-9664.' ),
		),
	);
}
