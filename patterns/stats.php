<?php
/**
 * Title: Stats
 * Slug: wp-santana/stats
 * Categories: wp-santana, featured
 * Description: Four headline figures on a light panel.
 */
$stats = array(
	array( '9', 'Licensed Agents', 'A close-knit, family-run team' ),
	array( '4', 'Featured Active Listings', 'Showcased above, from estates to condos' ),
	array( '2', 'Counties Served', 'Manatee &amp; Pinellas, Florida' ),
	array( '100%', 'Files Personally Reviewed', 'Every closing checked by the broker' ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"santana-section santana-stats","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull santana-section santana-stats"><!-- wp:group {"className":"stats-grid","layout":{"type":"default"}} -->
<div class="wp-block-group stats-grid"><?php foreach ( $stats as $s ) : ?><!-- wp:group {"className":"stat","layout":{"type":"default"}} -->
<div class="wp-block-group stat"><!-- wp:paragraph {"className":"v"} -->
<p class="v"><?php echo esc_html( $s[0] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"l"} -->
<p class="l"><?php echo esc_html( $s[1] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"s"} -->
<p class="s"><?php echo wp_kses_post( $s[2] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><?php endforeach; ?></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"fineprint"} -->
<p class="fineprint">Figures reflect the Santana &amp; Company team and current featured portfolio as of December 2026.</p>
<!-- /wp:paragraph --></section>
<!-- /wp:group -->
