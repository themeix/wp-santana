<?php
/**
 * Title: Journal (static sample)
 * Slug: wp-santana/journal
 * Categories: wp-santana, posts
 * Description: Three editorial article cards. Publish posts to replace them (see the "Journal (latest posts)" pattern).
 */
$articles = array(
	array( 'beach-houses.jpg', 'Black-and-white photo of beachfront homes with palm trees along a sandy Florida shore', 'Market Advisory · 5 Min Read', 'Gulf Coast Market Outlook &amp; Florida Valuation Trends', 'An in-depth analysis of migration patterns, discretionary capital influx, and inventory forecasts across our central and coastal corridors.' ),
	array( 'modern-home.jpg', 'Black-and-white photo of a modern white Florida home with glass walls, palms, and a private dock', 'Architecture &amp; Design · 4 Min Read', 'The Architectural Renaissance in Coastal Florida', 'Exploring how modern Mediterranean lines, organic minimalism, and climate-resilient engineering are shaping our finest private residences.' ),
	array( 'journal-kitchen.jpg', 'Black-and-white photo of a bright white kitchen with a marble waterfall island and pendant lighting', 'Seller Advice · 6 Min Read', 'Preparing Your Estate for Discerning Buyers', 'From staging architecture to curating cinematic video walk-throughs, how to position premier properties for exceptional returns.' ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"santana-section is-tight-top","layout":{"type":"constrained"}} -->
<section id="journal" class="wp-block-group alignfull santana-section is-tight-top"><!-- wp:group {"className":"section-head","layout":{"type":"default"}} -->
<div class="wp-block-group section-head"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-kicker"} -->
<p class="is-style-kicker">Editorial &amp; Market Intelligence</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Stories, Insights &amp; Inspiration</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"placeholder-note"} -->
<p class="placeholder-note">Placeholder articles — journal launching soon</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"grid-journal","layout":{"type":"default"}} -->
<div class="wp-block-group grid-journal"><?php foreach ( $articles as $a ) : ?><!-- wp:group {"tagName":"article","className":"article-card","layout":{"type":"default"}} -->
<article class="wp-block-group article-card"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"article-card__ph"} -->
<figure class="wp-block-image size-full article-card__ph"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/' . $a[0] ) ); ?>" alt="<?php echo esc_attr( $a[1] ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"article-card__body","layout":{"type":"default"}} -->
<div class="wp-block-group article-card__body"><!-- wp:paragraph {"className":"meta"} -->
<p class="meta"><?php echo wp_kses_post( $a[2] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo wp_kses_post( $a[3] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html( $a[4] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-textlink"} -->
<p class="is-style-textlink"><a href="#journal">Read Article →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></article>
<!-- /wp:group --><?php endforeach; ?></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
