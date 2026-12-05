<?php
/**
 * Title: Featured listings
 * Slug: wp-santana/listings
 * Categories: wp-santana, featured
 * Description: Four featured property cards with a property search bar.
 */
$listings = array(
	array( 'listing-estate.jpg', 'Aerial view of a large waterfront estate with pool, tennis court, and manicured grounds', 'Estate Acreage · 5 Acres', '$1,590,000', 'Single Family Residence for Sale', '5 Beds · 4 Baths · 5,396 Sq Ft · 5 Acres', '4310 61st St E', 'Palmetto, FL', 'Room to breathe — a private estate setting minutes from the coast.' ),
	array( 'listing-spanish.jpg', 'Spanish-Mediterranean style home with terracotta roof, arched windows, and palm trees', 'Historic Spanish-Mediterranean', '$2,250,000', 'Single Family Residence for Sale', '5 Beds · 5.5 Baths · 3,599 Sq Ft', '325 49th St N', 'St. Petersburg, FL', 'A historic Spanish-Mediterranean residence with parking for eight.' ),
	array( 'listing-condo.jpg', 'Beachfront condominium towers behind a wide sandy beach and the Gulf', 'Waterfront Condo · Holmes Beach', '$525,000', 'Condominium for Sale', '2 Beds · 2 Baths · Waterfront', '6400 Flotilla Dr Unit 15', 'Holmes Beach, FL', 'Westbay Point &amp; Moorings — island living on Anna Maria Sound.' ),
	array( 'listing-bradenton.jpg', 'Sunny single-story Florida home with tile roof, palms, and a manicured lawn', 'Newer Construction · 2021', '$405,000', 'Single Family Residence for Sale', '3 Beds · 2 Baths · 1,738 Sq Ft', '14331 Gnatcatcher Terrace', 'Bradenton, FL', 'Light, bright, and move-in ready in a quiet Bradenton enclave.' ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"santana-section is-tight-top","layout":{"type":"constrained"}} -->
<section id="properties" class="wp-block-group alignfull santana-section is-tight-top"><!-- wp:group {"className":"section-head","layout":{"type":"default"}} -->
<div class="wp-block-group section-head"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-kicker"} -->
<p class="is-style-kicker">Featured Listings · Stellar MLS</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Discover Exceptional Properties</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"lede"} -->
<p class="lede">A selection of premier residences currently represented by Santana &amp; Company across Florida's Gulf Coast.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"is-style-textlink"} -->
<p class="is-style-textlink"><a href="#contact">Ask About a Property →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"grid-listings","layout":{"type":"default"}} -->
<div class="wp-block-group grid-listings">
<?php foreach ( $listings as $l ) : ?>
<!-- wp:group {"tagName":"article","className":"listing","layout":{"type":"default"}} -->
<article class="wp-block-group listing"><!-- wp:group {"className":"listing__ph","layout":{"type":"default"}} -->
<div class="wp-block-group listing__ph"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/' . $l[0] ) ); ?>" alt="<?php echo esc_attr( $l[1] ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"listing__tag"} -->
<p class="listing__tag"><?php echo esc_html( $l[2] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"listing__info","layout":{"type":"default"}} -->
<div class="wp-block-group listing__info"><!-- wp:paragraph {"className":"price"} -->
<p class="price"><?php echo esc_html( $l[3] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"kind"} -->
<p class="kind"><?php echo esc_html( $l[4] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"status"} -->
<p class="status">Active</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"specs"} -->
<p class="specs"><?php echo esc_html( $l[5] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"addr","layout":{"type":"default"}} -->
<div class="wp-block-group addr"><!-- wp:paragraph {"className":"a1"} -->
<p class="a1"><?php echo esc_html( $l[6] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"a2"} -->
<p class="a2"><?php echo esc_html( $l[7] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"note"} -->
<p class="note"><?php echo wp_kses_post( $l[8] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></article>
<!-- /wp:group -->
<?php endforeach; ?>
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"santana-searchbar","layout":{"type":"default"}} -->
<div class="wp-block-group santana-searchbar"><!-- wp:paragraph {"className":"searchbar-title"} -->
<p class="searchbar-title">Looking for Something Specific Across Florida?</p>
<!-- /wp:paragraph -->

<!-- wp:search {"label":"Search properties","showLabel":false,"placeholder":"Enter city, neighborhood, address or MLS #","buttonText":"Search Properties"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
