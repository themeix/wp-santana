<?php
/**
 * Title: Buying and selling
 * Slug: wp-santana/buy-sell
 * Categories: wp-santana, services
 * Description: Two advisory cards for buyers and sellers.
 */
$cards = array(
	array(
		'id'    => 'buyers',
		'img'   => 'buyers-living-dog.jpg',
		'alt'   => 'Black-and-white photo of a light-filled living room opening to an ocean view, a white dog on the sofa, and red roses on the coffee table',
		'tag'   => 'For Buyers',
		'title' => 'Find a Place to Call Home.',
		'text'  => 'Discover your next home with a team that understands your lifestyle priorities and puts your family\'s best interests first. From off-market estates to private viewings, we illuminate every detail.',
		'items' => array( 'Comprehensive Stellar MLS and Private Network Access', 'Rigorous Comparative Valuation &amp; Due Diligence', 'Seamless Escrow, Inspection, &amp; Closing Concierge' ),
		'btn'   => 'Explore Buying',
		'style' => '',
	),
	array(
		'id'    => 'sellers',
		'img'   => 'sellers-dusk.jpg',
		'alt'   => 'Black-and-white photo of a luxury home glowing at twilight, reflected in its swimming pool, with red lounge chairs by the pool',
		'tag'   => 'For Sellers',
		'title' => 'Your Property Deserves More.',
		'text'  => 'Thoughtful marketing, expert guidance, and a personalized strategy designed around your goals. We showcase your residence through high-end editorial visuals and qualified buyer outreach.',
		'items' => array( 'High-End Architectural Photography &amp; Video Storytelling', 'Targeted Showcase Syndication &amp; Print Presence', 'Proven Record of Maximizing Net Seller Equity' ),
		'btn'   => 'Explore Selling',
		'style' => 'is-style-ghost',
	),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"santana-section is-tight-top","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull santana-section is-tight-top"><!-- wp:group {"className":"center-head","layout":{"type":"default"}} -->
<div class="wp-block-group center-head"><!-- wp:paragraph {"align":"center","className":"is-style-kicker"} -->
<p class="has-text-align-center is-style-kicker">Tailored Advisory</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center">Whether Buying or Selling</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">Every decision is backed by intelligence, market certainty, and dedicated advocacy.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"grid-bs","layout":{"type":"default"}} -->
<div class="wp-block-group grid-bs">
<?php foreach ( $cards as $c ) : ?>
<!-- wp:group {"tagName":"article","className":"bs-card","layout":{"type":"default"}} -->
<article id="<?php echo esc_attr( $c['id'] ); ?>" class="wp-block-group bs-card"><!-- wp:group {"className":"bs-card__ph","layout":{"type":"default"}} -->
<div class="wp-block-group bs-card__ph"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/' . $c['img'] ) ); ?>" alt="<?php echo esc_attr( $c['alt'] ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"bs-card__tag"} -->
<p class="bs-card__tag"><?php echo esc_html( $c['tag'] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"bs-card__body","layout":{"type":"default"}} -->
<div class="wp-block-group bs-card__body"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html( $c['title'] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html( $c['text'] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"is-style-checklist"} -->
<ul class="wp-block-list is-style-checklist"><?php foreach ( $c['items'] as $item ) : ?><!-- wp:list-item -->
<li><?php echo wp_kses_post( $item ); ?></li>
<!-- /wp:list-item --><?php endforeach; ?></ul>
<!-- /wp:list -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button<?php echo $c['style'] ? ' {"className":"' . esc_attr( $c['style'] ) . '"}' : ''; ?> -->
<div class="wp-block-button<?php echo $c['style'] ? ' ' . esc_attr( $c['style'] ) : ''; ?>"><a class="wp-block-button__link wp-element-button" href="#contact"><?php echo esc_html( $c['btn'] ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></article>
<!-- /wp:group -->
<?php endforeach; ?>
</div>
<!-- /wp:group --></section>
<!-- /wp:group -->
