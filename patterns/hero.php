<?php
/**
 * Title: Hero
 * Slug: wp-santana/hero
 * Categories: wp-santana, banner
 * Description: Full-height photo hero with headline and two calls to action.
 */
$img = get_theme_file_uri( 'assets/images/hero-pool.jpg' );
?>
<!-- wp:cover {"url":"<?php echo esc_url( $img ); ?>","alt":"Luxury beachfront home at dusk — infinity pool and palm trees with the beach and the Gulf beyond","dimRatio":50,"customOverlayColor":"#14100c","isUserOverlayColor":true,"minHeight":88,"minHeightUnit":"vh","align":"full","className":"santana-hero","layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull santana-hero" style="min-height:88vh"><span aria-hidden="true" class="wp-block-cover__background has-background-dim" style="background-color:#14100c"></span><img class="wp-block-cover__image-background" alt="Luxury beachfront home at dusk — infinity pool and palm trees with the beach and the Gulf beyond" src="<?php echo esc_url( $img ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:heading {"textAlign":"center","level":1} -->
<h1 class="wp-block-heading has-text-align-center">Exceptional Properties.<br><em>Personal Relationships.</em></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","className":"hero-sub"} -->
<p class="has-text-align-center hero-sub">Discover a more personal approach to real estate. Bespoke representation curated around your vision, legacy, and next chapter.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"hero-ctas","layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons hero-ctas"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#properties">Explore Properties</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline-light"} -->
<div class="wp-block-button is-style-outline-light"><a class="wp-block-button__link wp-element-button" href="#our-story">Meet Our Team</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:paragraph {"className":"hero-scroll"} -->
<p class="hero-scroll">Scroll to Explore</p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:cover -->
