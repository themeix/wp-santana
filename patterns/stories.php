<?php
/**
 * Title: Client stories
 * Slug: wp-santana/stories
 * Categories: wp-santana, testimonials
 * Description: Three client testimonial cards.
 */
$stories = array(
	array( 'Sample story: a family finds its waterfront home on Anna Maria Island, guided patiently from first tour to closing day — and welcomed like neighbors, not numbers.', 'Client Story One', 'Placeholder · Waterfront Purchase' ),
	array( 'Sample story: longtime homeowners sell the family home with a marketing plan built around their memories — and a result that honored both the house and its history.', 'Client Story Two', 'Placeholder · Family Home Sale' ),
	array( 'Sample story: out-of-state buyers relocate to Bradenton with video tours, honest guidance on every contract detail, and a broker who answered every call.', 'Client Story Three', 'Placeholder · Relocation Purchase' ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"santana-section santana-stories","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull santana-section santana-stories"><!-- wp:group {"className":"center-head","layout":{"type":"default"}} -->
<div class="wp-block-group center-head"><!-- wp:paragraph {"align":"center","className":"is-style-kicker"} -->
<p class="has-text-align-center is-style-kicker">Client Stories</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center">Relationships That Last Beyond the Sale.</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">Firsthand accounts from the families and neighbors who have placed their trust in Santana &amp; Company.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"ph-note"} -->
<p class="ph-note"><span class="placeholder-note">Placeholder stories — real client testimonials coming soon</span></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"grid-stories","layout":{"type":"default"}} -->
<div class="wp-block-group grid-stories"><?php foreach ( $stories as $s ) : ?><!-- wp:group {"tagName":"article","className":"story","layout":{"type":"default"}} -->
<article class="wp-block-group story"><!-- wp:paragraph {"className":"qmark"} -->
<p class="qmark">“</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"story__text"} -->
<p class="story__text"><?php echo esc_html( $s[0] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"who","layout":{"type":"default"}} -->
<div class="wp-block-group who"><!-- wp:paragraph {"className":"n"} -->
<p class="n"><?php echo esc_html( $s[1] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"d"} -->
<p class="d"><?php echo esc_html( $s[2] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></article>
<!-- /wp:group --><?php endforeach; ?></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
