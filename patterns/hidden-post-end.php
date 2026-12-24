<?php
/**
 * Title: Tags and neighbors of a post
 * Slug: kerbit/hidden-post-end
 * Inserter: no
 *
 * @package Kerbit
 */

?>
<!-- wp:group {"align":"full","className":"kerbit-after","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull kerbit-after"><!-- wp:post-terms {"term":"post_tag","separator":"","className":"is-style-tags"} /-->

<!-- wp:group {"tagName":"nav","className":"kerbit-neighbors","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"},"ariaLabel":"<?php esc_attr_e( 'More posts', 'kerbit' ); ?>"} -->
<nav aria-label="<?php esc_attr_e( 'More posts', 'kerbit' ); ?>" class="wp-block-group kerbit-neighbors"><!-- wp:post-navigation-link {"type":"previous","arrow":"chevron","label":"<?php esc_attr_e( 'Earlier', 'kerbit' ); ?>","showTitle":true} /-->

<!-- wp:post-navigation-link {"arrow":"chevron","label":"<?php esc_attr_e( 'Later', 'kerbit' ); ?>","showTitle":true} /--></nav>
<!-- /wp:group --></div>
<!-- /wp:group -->
