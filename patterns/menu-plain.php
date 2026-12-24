<?php
/**
 * Title: A short menu without pictures
 * Slug: kerbit/menu-plain
 * Categories: kerbit-sections, services
 * Description: Two columns with names and prices on the color of the page.
 * Viewport width: 1400
 *
 * @package Kerbit
 */

?>
<!-- wp:group {"align":"full","className":"kerbit-section","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull kerbit-section"><!-- wp:heading {"align":"wide","fontSize":"x-large"} -->
<h2 class="wp-block-heading alignwide has-x-large-font-size"><?php esc_html_e( 'Lunch, Saturday and Sunday', 'kerbit' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"side"} -->
<h3 class="wp-block-heading has-side-font-size"><?php esc_html_e( 'To begin', 'kerbit' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:group {"className":"kerbit-dishes","style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group kerbit-dishes"><!-- wp:group {"className":"kerbit-dish","style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group kerbit-dish"><!-- wp:group {"className":"kerbit-dish__line","style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
<div class="wp-block-group kerbit-dish__line"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Soup of the day', 'kerbit' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"kerbit-dish__price"} -->
<p class="kerbit-dish__price"><?php esc_html_e( '8 €', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'With bread from the oven.', 'kerbit' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-quiet","fontSize":"small"} -->
<p class="is-style-quiet has-small-font-size"><?php esc_html_e( 'Vegetarian. Contains gluten, celery', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"kerbit-dish","style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group kerbit-dish"><!-- wp:group {"className":"kerbit-dish__line","style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
<div class="wp-block-group kerbit-dish__line"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Leeks from the embers', 'kerbit' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"kerbit-dish__price"} -->
<p class="kerbit-dish__price"><?php esc_html_e( '12 €', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'With hazelnut and mustard.', 'kerbit' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-quiet","fontSize":"small"} -->
<p class="is-style-quiet has-small-font-size"><?php esc_html_e( 'Vegan. Contains tree nuts, mustard', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"side"} -->
<h3 class="wp-block-heading has-side-font-size"><?php esc_html_e( 'To fill you up', 'kerbit' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:group {"className":"kerbit-dishes","style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group kerbit-dishes"><!-- wp:group {"className":"kerbit-dish","style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group kerbit-dish"><!-- wp:group {"className":"kerbit-dish__line","style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
<div class="wp-block-group kerbit-dish__line"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Pasta with tomatoes', 'kerbit' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"kerbit-dish__price"} -->
<p class="kerbit-dish__price"><?php esc_html_e( '15 €', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Baked tomatoes, spinach and basil.', 'kerbit' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-quiet","fontSize":"small"} -->
<p class="is-style-quiet has-small-font-size"><?php esc_html_e( 'Vegetarian. Contains gluten, milk', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"kerbit-dish","style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group kerbit-dish"><!-- wp:group {"className":"kerbit-dish__line","style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
<div class="wp-block-group kerbit-dish__line"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Steak sandwich', 'kerbit' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"kerbit-dish__price"} -->
<p class="kerbit-dish__price"><?php esc_html_e( '17 €', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Cold roast beef, pickled onion and mustard.', 'kerbit' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-quiet","fontSize":"small"} -->
<p class="is-style-quiet has-small-font-size"><?php esc_html_e( 'Contains gluten, mustard', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
