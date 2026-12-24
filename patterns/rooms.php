<?php
/**
 * Title: Rooms for parties
 * Slug: kerbit/rooms
 * Categories: kerbit-sections, services, gallery
 * Keywords: private dining, rooms, party, wedding
 * Description: Two tall pictures with the name of the room, a text and the number of seats.
 * Viewport width: 1400
 *
 * @package Kerbit
 */

?>
<!-- wp:group {"align":"full","className":"kerbit-section","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull kerbit-section"><!-- wp:columns {"verticalAlignment":"bottom","align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|30","left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-bottom"><!-- wp:column {"verticalAlignment":"bottom","width":"60%"} -->
<div class="wp-block-column is-vertically-aligned-bottom" style="flex-basis:60%"><!-- wp:heading {"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'Two rooms, one kitchen', 'kerbit' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"bottom"} -->
<div class="wp-block-column is-vertically-aligned-bottom"><!-- wp:paragraph {"className":"is-style-quiet"} -->
<p class="is-style-quiet"><?php esc_html_e( 'Birthdays, weddings or a quiet table for a contract. We cook the same food as next door.', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"grid","columnCount":2,"minimumColumnWidth":"18rem"}} -->
<div class="wp-block-group alignwide"><!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/cellar.webp' ) ); ?>","alt":"<?php esc_attr_e( 'Wine cellar with a long row of oak barrels', 'kerbit' ); ?>","minHeight":34,"minHeightUnit":"rem","gradient":"shade-start","contentPosition":"bottom left","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","right":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40"}}},"textColor":"glow","layout":{"type":"default"}} -->
<div class="wp-block-cover has-custom-content-position is-position-bottom-left has-glow-color has-text-color" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40);min-height:34rem"><img class="wp-block-cover__image-background" alt="<?php esc_attr_e( 'Wine cellar with a long row of oak barrels', 'kerbit' ); ?>" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/cellar.webp' ) ); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim wp-block-cover__gradient-background has-background-gradient has-shade-start-gradient-background"></span><div class="wp-block-cover__inner-container"><!-- wp:heading {"level":3,"fontSize":"side"} -->
<h3 class="wp-block-heading has-side-font-size"><?php esc_html_e( 'The cellar', 'kerbit' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'A round table between the barrels, with candles and thick walls.', 'kerbit' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php esc_html_e( 'Up to 8 guests', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:cover -->

<!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/chandelier.webp' ) ); ?>","alt":"<?php esc_attr_e( 'Brass chandelier with many lights under a dark wooden ceiling', 'kerbit' ); ?>","minHeight":34,"minHeightUnit":"rem","gradient":"shade-start","contentPosition":"bottom left","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","right":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40"}}},"textColor":"glow","layout":{"type":"default"}} -->
<div class="wp-block-cover has-custom-content-position is-position-bottom-left has-glow-color has-text-color" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40);min-height:34rem"><img class="wp-block-cover__image-background" alt="<?php esc_attr_e( 'Brass chandelier with many lights under a dark wooden ceiling', 'kerbit' ); ?>" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/chandelier.webp' ) ); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim wp-block-cover__gradient-background has-background-gradient has-shade-start-gradient-background"></span><div class="wp-block-cover__inner-container"><!-- wp:heading {"level":3,"fontSize":"side"} -->
<h3 class="wp-block-heading has-side-font-size"><?php esc_html_e( 'The large room', 'kerbit' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'High windows, a piano and a door of its own to the street.', 'kerbit' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php esc_html_e( 'Up to 40 guests', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
