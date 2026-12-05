<?php
/**
 * Title: Journal (latest posts)
 * Slug: wp-santana/journal-latest
 * Categories: wp-santana, posts
 * Description: Journal section showing your three latest posts, with a link to the full journal.
 */
$journal_id  = (int) get_option( 'page_for_posts' );
$journal_url = $journal_id ? get_permalink( $journal_id ) : home_url( '/journal/' );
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

<!-- wp:paragraph {"className":"is-style-textlink"} -->
<p class="is-style-textlink"><a href="<?php echo esc_url( $journal_url ); ?>">View All Articles →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:query {"queryId":11,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false}} -->
<div class="wp-block-query"><!-- wp:post-template {"className":"grid-journal","layout":{"type":"default"}} -->
<!-- wp:group {"tagName":"article","className":"article-card","layout":{"type":"default"}} -->
<article class="wp-block-group article-card"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/10","className":"article-card__ph"} /-->

<!-- wp:group {"className":"article-card__body","layout":{"type":"default"}} -->
<div class="wp-block-group article-card__body"><!-- wp:group {"className":"meta","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group meta"><!-- wp:post-terms {"term":"category"} /-->

<!-- wp:post-time-to-read /--></div>
<!-- /wp:group -->

<!-- wp:post-title {"level":3,"isLink":true} /-->

<!-- wp:post-excerpt {"excerptLength":24} /-->

<!-- wp:read-more {"content":"Read Article →"} /--></div>
<!-- /wp:group --></article>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:paragraph {"className":"journal-empty"} -->
<p class="journal-empty">New articles are on the way. In the meantime, call 941-226-9664 for a private market briefing.</p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></section>
<!-- /wp:group -->
