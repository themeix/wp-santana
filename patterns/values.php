<?php
/**
 * Title: Core values
 * Slug: wp-santana/values
 * Categories: wp-santana, about
 * Description: Photo with quote card beside three numbered values.
 */
$values = array(
	array( 'I', 'Bespoke Advisory', 'Tailored acquisition and disposition strategies designed specifically around your financial portfolio and family timing.' ),
	array( 'II', 'Family Values &amp; Discretion', 'Operating with complete privacy, emotional intelligence, and integrity that outlasts the closing table.' ),
	array( 'III', 'Relentless Negotiation', 'Decades of contract nuance and market mastery safeguarding your equity at every critical turning point.' ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"santana-section santana-values","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull santana-section santana-values"><!-- wp:columns {"verticalAlignment":"center"} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:group {"className":"values-photo","layout":{"type":"default"}} -->
<div class="wp-block-group values-photo"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/values-bedroom-cat.jpg' ) ); ?>" alt="Black-and-white photo of a bright, serene primary bedroom with tall windows and natural light, red pillows, and a white cat asleep on the bedding"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"quote-card","layout":{"type":"default"}} -->
<div class="wp-block-group quote-card"><!-- wp:paragraph {"className":"qc-k"} -->
<p class="qc-k">Independent Standard</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"qc-t"} -->
<p class="qc-t">"Personal commitment isn't just our tagline; it's our daily practice."</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:paragraph {"className":"is-style-kicker"} -->
<p class="is-style-kicker">Our Core Values</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">A More Personal Way Home.</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"values-intro"} -->
<p class="values-intro">We believe exceptional real estate service begins with understanding people. Every client has a unique story, and every property represents a new possibility. In an era dominated by impersonal algorithms and corporate chains, we champion authentic, relationship-driven representation.</p>
<!-- /wp:paragraph -->
<?php foreach ( $values as $v ) : ?>

<!-- wp:group {"className":"value-item","layout":{"type":"default"}} -->
<div class="wp-block-group value-item"><!-- wp:paragraph {"className":"num"} -->
<p class="num"><?php echo esc_html( $v[0] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo wp_kses_post( $v[1] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html( $v[2] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<?php endforeach; ?>

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-dark"} -->
<div class="wp-block-button is-style-dark"><a class="wp-block-button__link wp-element-button" href="#our-story">Learn More About Us</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
