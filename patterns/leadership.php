<?php
/**
 * Title: Leadership
 * Slug: wp-santana/leadership
 * Categories: wp-santana, team
 * Description: Founder profile card with bio, quote, and key facts.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"santana-section is-tight-top","layout":{"type":"constrained"}} -->
<section id="our-story" class="wp-block-group alignfull santana-section is-tight-top"><!-- wp:group {"className":"center-head","layout":{"type":"default"}} -->
<div class="wp-block-group center-head"><!-- wp:paragraph {"align":"center","className":"is-style-kicker"} -->
<p class="has-text-align-center is-style-kicker">Leadership &amp; Heritage</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center">Built on Relationships. United by Family.</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">Behind every successful real estate journey is a team that genuinely cares. As a family brokerage, we bring unmatched warmth and mastery to Florida Gulf Coast living.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"founder","layout":{"type":"default"}} -->
<div class="wp-block-group founder"><!-- wp:group {"className":"founder__portrait","layout":{"type":"default"}} -->
<div class="wp-block-group founder__portrait"><!-- wp:paragraph {"className":"monogram"} -->
<p class="monogram">RS</p>
<!-- /wp:paragraph -->

<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"p-name"} -->
<p class="p-name">Ruth Santana</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"p-role"} -->
<p class="p-role">Broker &amp; Founder</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"placeholder-note"} -->
<p class="placeholder-note">Portrait photo to come</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"founder__bio","layout":{"type":"default"}} -->
<div class="wp-block-group founder__bio"><!-- wp:paragraph {"className":"is-style-kicker"} -->
<p class="is-style-kicker">Broker &amp; Founder</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Ruth Santana</h3>
<!-- /wp:heading -->

<!-- wp:quote -->
<blockquote class="wp-block-quote"><!-- wp:paragraph -->
<p>"Our clients aren't accounts on a spreadsheet; they are friends, neighbors, and partners who trust us with their life's most meaningful milestones."</p>
<!-- /wp:paragraph --></blockquote>
<!-- /wp:quote -->

<!-- wp:paragraph -->
<p>Ruth founded Santana &amp; Company Real Estate in Bradenton to restore warmth, human connection, and uncompromising professionalism to the boutique real estate landscape — guiding buyers and sellers across Manatee and Pinellas counties with a compliance-first, relationship-driven practice.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>From first showing to final signature, Ruth personally oversees every file — every contract, disclosure, and closing document — so nothing is left to chance.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"facts","layout":{"type":"default"}} -->
<div class="wp-block-group facts"><?php
foreach ( array( array( 'Bradenton, FL', 'Home Office' ), array( 'Stellar MLS', 'Premier Broker' ), array( '100%', 'Client Commitment' ) ) as $f ) :
	?><!-- wp:group {"className":"fact","layout":{"type":"default"}} -->
<div class="wp-block-group fact"><!-- wp:paragraph {"className":"f-v"} -->
<p class="f-v"><?php echo esc_html( $f[0] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"f-l"} -->
<p class="f-l"><?php echo esc_html( $f[1] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><?php endforeach; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"team-note"} -->
<p class="team-note"><strong>The Santana &amp; Company team</strong> — a close-knit group of licensed Florida agents serving Bradenton, Palmetto, Holmes Beach, and St. Petersburg. Individual agent profiles are coming soon; call <a href="tel:+19412269664">941-226-9664</a> and we'll match you with the right advisor.</p>
<!-- /wp:paragraph --></section>
<!-- /wp:group -->
