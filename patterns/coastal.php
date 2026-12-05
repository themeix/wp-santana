<?php
/**
 * Title: Coastal band
 * Slug: wp-santana/coastal
 * Categories: wp-santana, call-to-action
 * Description: Full-width photo band with a statement and two calls to action.
 */
$img = get_theme_file_uri( 'assets/images/lifestyle-kitchen.jpg' );
?>
<!-- wp:cover {"url":"<?php echo esc_url( $img ); ?>","alt":"Bright white luxury kitchen with a marble island, crystal pendant lights, and a vase of red roses","dimRatio":50,"customOverlayColor":"#12181a","isUserOverlayColor":true,"align":"full","className":"santana-coastal","layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull santana-coastal"><span aria-hidden="true" class="wp-block-cover__background has-background-dim" style="background-color:#12181a"></span><img class="wp-block-cover__image-background" alt="Bright white luxury kitchen with a marble island, crystal pendant lights, and a vase of red roses" src="<?php echo esc_url( $img ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:paragraph {"align":"center","className":"is-style-kicker"} -->
<p class="has-text-align-center is-style-kicker">Curated Architecture</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center">Where Timeless Design Meets <em>Unrivaled Florida Living</em></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","className":"coastal-text"} -->
<p class="has-text-align-center coastal-text">Every acquisition is guided by architectural pedigree, coastal integrity, and bespoke stewardship tailored to your long-term vision.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-white"} -->
<div class="wp-block-button is-style-white"><a class="wp-block-button__link wp-element-button" href="#properties">Explore Portfolio</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline-light"} -->
<div class="wp-block-button is-style-outline-light"><a class="wp-block-button__link wp-element-button" href="#contact">Request Private Consultation</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div></div>
<!-- /wp:cover -->
