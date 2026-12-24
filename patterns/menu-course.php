<?php
/**
 * Title: One course of the menu
 * Slug: kerbit/menu-course
 * Categories: kerbit-sections, services
 * Description: One course with a picture, four dishes and their prices.
 * Viewport width: 1400
 *
 * @package Kerbit
 */

?>
<!-- wp:group {"align":"full","className":"kerbit-section","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull kerbit-section"><!-- wp:group {"align":"wide","className":"kerbit-menu is-style-section-panel","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide kerbit-menu is-style-section-panel"><!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|60"}}},"anchor":"from-the-fire"} -->
<div class="wp-block-columns" id="from-the-fire"><!-- wp:column {"width":"33.33%"} -->
<div class="wp-block-column" style="flex-basis:33.33%"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'From the fire', 'kerbit' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kerbit-menu__picture"} -->
<figure class="wp-block-image size-full kerbit-menu__picture"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/steak.webp' ) ); ?>" alt="<?php esc_attr_e( 'Sliced steak with butter, beans and tomatoes', 'kerbit' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"is-style-quiet"} -->
<p class="is-style-quiet"><?php esc_html_e( 'Everything here has met the oak embers, some of it for hours.', 'kerbit' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"kerbit-dishes","style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group kerbit-dishes"><!-- wp:group {"className":"kerbit-dish","style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group kerbit-dish"><!-- wp:group {"className":"kerbit-dish__line","style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
<div class="wp-block-group kerbit-dish__line"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Sirloin for two', 'kerbit' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"kerbit-dish__price"} -->
<p class="kerbit-dish__price"><?php esc_html_e( '86 €', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Dry aged for forty days, carved at your table.', 'kerbit' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-quiet","fontSize":"small"} -->
<p class="is-style-quiet has-small-font-size"><?php esc_html_e( 'Contains milk', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"kerbit-dish","style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group kerbit-dish"><!-- wp:group {"className":"kerbit-dish__line","style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
<div class="wp-block-group kerbit-dish__line"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Rib of beef', 'kerbit' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"kerbit-dish__price"} -->
<p class="kerbit-dish__price"><?php esc_html_e( '54 €', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'From the bone, with smoked salt and bone marrow.', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"kerbit-dish","style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group kerbit-dish"><!-- wp:group {"className":"kerbit-dish__line","style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
<div class="wp-block-group kerbit-dish__line"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Lamb shank', 'kerbit' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"kerbit-dish__price"} -->
<p class="kerbit-dish__price"><?php esc_html_e( '46 €', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Cooked slowly for a whole night, with peppers and mash.', 'kerbit' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-quiet","fontSize":"small"} -->
<p class="is-style-quiet has-small-font-size"><?php esc_html_e( 'Contains milk, celery, sulfites', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"kerbit-dish","style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group kerbit-dish"><!-- wp:group {"className":"kerbit-dish__line","style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
<div class="wp-block-group kerbit-dish__line"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Cabbage from the embers', 'kerbit' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"kerbit-dish__price"} -->
<p class="kerbit-dish__price"><?php esc_html_e( '26 €', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Roasted whole until sweet, with brown butter, sesame and lemon.', 'kerbit' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-quiet","fontSize":"small"} -->
<p class="is-style-quiet has-small-font-size"><?php esc_html_e( 'Vegetarian. Contains milk, sesame', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
