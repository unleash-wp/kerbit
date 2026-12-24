<?php
/**
 * Title: The room, with a picture to the edge
 * Slug: kerbit/room
 * Categories: kerbit-sections, about
 * Description: A picture that runs to the edge of the window, a text and three rows with icons.
 * Viewport width: 1400
 *
 * @package Kerbit
 */

?>
<!-- wp:group {"align":"full","className":"kerbit-section","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull kerbit-section"><!-- wp:columns {"verticalAlignment":"center","align":"full","className":"kerbit-edge","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignfull are-vertically-aligned-center kerbit-edge"><!-- wp:column {"verticalAlignment":"center","width":"52%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:52%"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kerbit-tall"} -->
<figure class="wp-block-image size-full kerbit-tall"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/room.webp' ) ); ?>" alt="<?php esc_attr_e( 'Dining room with dark beams, wooden tables and many small lamps', 'kerbit' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:heading {"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'A room for forty', 'kerbit' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-quiet"} -->
<p class="is-style-quiet"><?php esc_html_e( 'The house is old, and we changed as little as we could. The tables come from the carpenter next door.', 'kerbit' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"kerbit-features","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group kerbit-features"><!-- wp:group {"style":{"spacing":{"blockGap":"2rem"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"core/star-empty","className":"is-style-candle","style":{"dimensions":{"width":"3.5rem"}}} /-->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Beams from 1890', 'kerbit' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-quiet"} -->
<p class="is-style-quiet"><?php esc_html_e( 'We left the old wood as we found it, dark from a hundred winters.', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"2rem"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"core/star-empty","className":"is-style-cutlery","style":{"dimensions":{"width":"3.5rem"}}} /-->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Forty seats', 'kerbit' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-quiet"} -->
<p class="is-style-quiet"><?php esc_html_e( 'Never more, so the kitchen can cook every plate itself.', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"2rem"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"core/star-empty","className":"is-style-cloche","style":{"dimensions":{"width":"3.5rem"}}} /-->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'One seating', 'kerbit' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-quiet"} -->
<p class="is-style-quiet"><?php esc_html_e( 'Your table is yours for the evening. You can stay until we turn off the lights.', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
