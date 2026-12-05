<?php
/**
 * Title: Neighborhood spotlights
 * Slug: wp-santana/neighborhoods
 * Categories: wp-santana, gallery
 * Description: Three photo tiles linking to community collections.
 */
$tiles = array(
	array( 'neigh-waterfront.jpg', 'Black-and-white aerial view of Anna Maria Island — white sand beach and Gulf water', 'is-big is-gray', 'Gulf Coast &amp; Waterways', 'Waterfront &amp; Coastal Estates', 'From private boat slips in Holmes Beach to panoramic Gulf horizons on Anna Maria Island, discover unmatched sanctuary on the water.', 'Explore Waterfront Enclaves →' ),
	array( 'neigh-golf.jpg', 'Black-and-white aerial view of a Florida golf community with fairways, lakes, and homes', '', 'Private Fairways', 'Golf &amp; Country Club Enclaves', '', 'Explore Golf Living →' ),
	array( 'neigh-downtown.jpg', 'Black-and-white photo of the historic Snell Arcade tower in downtown St. Petersburg, Florida', 'is-gray', 'City Elegance', 'Historic Downtown &amp; Urban Luxury', '', 'Explore Urban Living →' ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"santana-section is-tight-top","layout":{"type":"constrained"}} -->
<section id="communities" class="wp-block-group alignfull santana-section is-tight-top"><!-- wp:group {"className":"section-head","layout":{"type":"default"}} -->
<div class="wp-block-group section-head"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-kicker"} -->
<p class="is-style-kicker">Neighborhood Spotlights</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Find Your Place. Love Where You Live.</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"lede"} -->
<p class="lede">Explore the distinctive neighborhoods, coastal enclaves, and premier communities across Florida's Gulf Coast.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"is-style-textlink"} -->
<p class="is-style-textlink"><a href="#contact">Explore All Communities →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"grid-neigh","layout":{"type":"default"}} -->
<div class="wp-block-group grid-neigh">
<?php
foreach ( $tiles as $t ) :
	$url     = get_theme_file_uri( 'assets/images/' . $t[0] );
	$classes = trim( 'neigh ' . $t[2] );
	?>
<!-- wp:cover {"url":"<?php echo esc_url( $url ); ?>","alt":"<?php echo esc_attr( $t[1] ); ?>","dimRatio":50,"customOverlayColor":"#0f0c0a","isUserOverlayColor":true,"contentPosition":"bottom left","className":"<?php echo esc_attr( $classes ); ?>","layout":{"type":"default"}} -->
<div class="wp-block-cover has-custom-content-position is-position-bottom-left <?php echo esc_attr( $classes ); ?>"><span aria-hidden="true" class="wp-block-cover__background has-background-dim" style="background-color:#0f0c0a"></span><img class="wp-block-cover__image-background" alt="<?php echo esc_attr( $t[1] ); ?>" src="<?php echo esc_url( $url ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:paragraph {"className":"n-k"} -->
<p class="n-k"><?php echo wp_kses_post( $t[3] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo wp_kses_post( $t[4] ); ?></h3>
<!-- /wp:heading -->
<?php if ( $t[5] ) : ?>

<!-- wp:paragraph -->
<p><?php echo esc_html( $t[5] ); ?></p>
<!-- /wp:paragraph -->
<?php endif; ?>

<!-- wp:paragraph {"className":"n-link"} -->
<p class="n-link"><a href="#properties"><?php echo esc_html( $t[6] ); ?></a></p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:cover -->
<?php endforeach; ?>
</div>
<!-- /wp:group --></section>
<!-- /wp:group -->
