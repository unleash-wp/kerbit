<?php
/**
 * Title: Latest posts in a slider
 * Slug: kerbit/journal-slider
 * Categories: kerbit-sections, posts
 * Description: Six posts with tall pictures in a row that moves sideways.
 * Block Types: core/query
 * Viewport width: 1400
 *
 * @package Kerbit
 */

?>
<!-- wp:group {"align":"full","className":"kerbit-section","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull kerbit-section"><!-- wp:heading {"align":"wide","fontSize":"x-large"} -->
<h2 class="wp-block-heading alignwide has-x-large-font-size"><?php esc_html_e( 'From the journal', 'kerbit' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:query {"query":{"perPage":6,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"exclude","inherit":false},"align":"full","layout":{"type":"constrained"}} -->
<div class="wp-block-query alignfull"><!-- wp:post-template {"align":"full","className":"is-style-slider","layout":{"type":"default"}} -->
<!-- wp:post-featured-image /-->

<!-- wp:post-date /-->

<!-- wp:post-title {"level":3,"isLink":true} /-->

<!-- wp:post-excerpt {"excerptLength":24} /-->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'There are no posts yet.', 'kerbit' ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->
