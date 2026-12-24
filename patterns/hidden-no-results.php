<?php
/**
 * Title: No posts found
 * Slug: kerbit/hidden-no-results
 * Inserter: no
 *
 * @package Kerbit
 */

?>
<!-- wp:group {"layout":{"type":"constrained","justifyContent":"left","contentSize":"36rem"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-lead"} -->
<p class="is-style-lead"><?php esc_html_e( 'Nothing was found. Try a shorter word or a different one.', 'kerbit' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:search {"label":"<?php esc_attr_e( 'Search this site', 'kerbit' ); ?>","showLabel":false,"placeholder":"<?php esc_attr_e( 'Enter a word', 'kerbit' ); ?>","width":36,"widthUnit":"rem","buttonText":"<?php esc_attr_e( 'Search', 'kerbit' ); ?>"} /--></div>
<!-- /wp:group -->
