<?php
/**
 * Title: Contact
 * Slug: wp-santana/contact
 * Categories: wp-santana, contact
 * Description: Contact details beside a working contact form ([santana_contact_form]).
 */
$img = get_theme_file_uri( 'assets/images/beach-houses.jpg' );
$details = array(
	array( 'Direct Office', '3908 26th St W, Bradenton, FL' ),
	array( 'Telephone', '<a href="tel:+19412269664">941-226-9664</a>' ),
	array( 'Private Email', '<a href="mailto:RuthSantanaRealEstate@gmail.com">RuthSantanaRealEstate@gmail.com</a>' ),
	array( 'Online', '<a href="https://www.SantanaCompanyRealty.com" target="_blank" rel="noreferrer noopener">www.SantanaCompanyRealty.com</a>' ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"santana-section is-tight-top","layout":{"type":"constrained"}} -->
<section id="contact" class="wp-block-group alignfull santana-section is-tight-top"><!-- wp:group {"className":"contact-card","layout":{"type":"default"}} -->
<div class="wp-block-group contact-card"><!-- wp:cover {"url":"<?php echo esc_url( $img ); ?>","dimRatio":50,"customOverlayColor":"#ffffff","isUserOverlayColor":true,"isDark":false,"className":"contact-side","layout":{"type":"default"}} -->
<div class="wp-block-cover is-light contact-side"><span aria-hidden="true" class="wp-block-cover__background has-background-dim" style="background-color:#ffffff"></span><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( $img ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:paragraph {"className":"is-style-kicker"} -->
<p class="is-style-kicker">Begin the Conversation</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Your journey begins with a conversation.</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Whether you are exploring a property acquisition, preparing an estate for sale, or seeking trusted advice, we welcome the opportunity to connect.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"c-details","layout":{"type":"default"}} -->
<div class="wp-block-group c-details"><?php foreach ( $details as $d ) : ?><!-- wp:paragraph {"className":"c-label"} -->
<p class="c-label"><?php echo esc_html( $d[0] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"c-value"} -->
<p class="c-value"><?php echo wp_kses_post( $d[1] ); ?></p>
<!-- /wp:paragraph --><?php endforeach; ?></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->

<!-- wp:group {"className":"contact-form-col","layout":{"type":"default"}} -->
<div class="wp-block-group contact-form-col"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Send a Confidential Message</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"sub"} -->
<p class="sub">Fill in your details below and Ruth will respond promptly.</p>
<!-- /wp:paragraph -->

<!-- wp:shortcode -->
[santana_contact_form]
<!-- /wp:shortcode --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
