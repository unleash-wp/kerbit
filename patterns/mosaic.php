<?php
/**
 * Title: Pictures and words as tiles
 * Slug: kerbit/mosaic
 * Categories: kerbit-sections, gallery, about
 * Keywords: bento, mosaic, grid, house
 * Description: Tiles of different sizes with pictures, a number and short texts.
 * Viewport width: 1400
 *
 * @package Kerbit
 */

?>
<!-- wp:group {"align":"full","className":"kerbit-section","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull kerbit-section"><!-- wp:heading {"align":"wide","fontSize":"x-large"} -->
<h2 class="wp-block-heading alignwide has-x-large-font-size"><?php esc_html_e( 'From the first ember to the last candle', 'kerbit' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"align":"wide","className":"kerbit-tiles","style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"14rem"}} -->
<div class="wp-block-group alignwide kerbit-tiles"><!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/steak.webp' ) ); ?>","alt":"<?php esc_attr_e( 'Grilled steak in slices with butter on a white plate', 'kerbit' ); ?>","minHeight":34,"minHeightUnit":"rem","gradient":"shade-start","contentPosition":"bottom left","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","right":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40"}},"layout":{"columnSpan":2,"rowSpan":2}},"textColor":"glow","layout":{"type":"default"}} -->
<div class="wp-block-cover has-custom-content-position is-position-bottom-left has-glow-color has-text-color" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40);min-height:34rem"><img class="wp-block-cover__image-background" alt="<?php esc_attr_e( 'Grilled steak in slices with butter on a white plate', 'kerbit' ); ?>" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/steak.webp' ) ); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim wp-block-cover__gradient-background has-background-gradient has-shade-start-gradient-background"></span><div class="wp-block-cover__inner-container"><!-- wp:heading {"level":3,"fontSize":"side"} -->
<h3 class="wp-block-heading has-side-font-size"><?php esc_html_e( 'Off the fire', 'kerbit' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Rested for as long as it cooked.', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:cover -->

<!-- wp:group {"className":"is-style-section-accent","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","right":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40"},"blockGap":"0.75rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-section-accent" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)"><!-- wp:paragraph {"className":"is-style-figure"} -->
<p class="is-style-figure"><?php esc_html_e( '320°', 'kerbit' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'is how hot the embers are when the first plate leaves the kitchen.', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/candle.webp' ) ); ?>","alt":"<?php esc_attr_e( 'Small candle in a ribbed glass in the dark', 'kerbit' ); ?>","dimRatio":0,"minHeight":16,"minHeightUnit":"rem","layout":{"type":"default"}} -->
<div class="wp-block-cover" style="min-height:16rem"><img class="wp-block-cover__image-background" alt="<?php esc_attr_e( 'Small candle in a ribbed glass in the dark', 'kerbit' ); ?>" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/candle.webp' ) ); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container"></div></div>
<!-- /wp:cover -->

<!-- wp:group {"className":"is-style-section-raised","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","right":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40"},"blockGap":"0.75rem"},"layout":{"columnSpan":2}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-section-raised" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)"><!-- wp:icon {"icon":"core/star-empty","className":"is-style-cloche","style":{"dimensions":{"width":"3.5rem"}}} /-->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'One table, one evening', 'kerbit' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-quiet"} -->
<p class="is-style-quiet"><?php esc_html_e( 'Nobody waits for your chair. Stay until the fire is out.', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
