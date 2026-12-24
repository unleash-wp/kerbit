<?php
/**
 * Title: Dishes in a slider
 * Slug: kerbit/house-dishes
 * Categories: kerbit-sections, gallery, services
 * Description: Dishes with picture, name and price in a row that moves sideways.
 * Viewport width: 1400
 *
 * @package Kerbit
 */

?>
<!-- wp:group {"align":"full","className":"kerbit-section","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull kerbit-section"><!-- wp:columns {"verticalAlignment":"bottom","align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|30","left":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-bottom"><!-- wp:column {"verticalAlignment":"bottom","width":"58%"} -->
<div class="wp-block-column is-vertically-aligned-bottom" style="flex-basis:58%"><!-- wp:heading {"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'What guests come back for', 'kerbit' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"bottom","width":"28%"} -->
<div class="wp-block-column is-vertically-aligned-bottom" style="flex-basis:28%"><!-- wp:paragraph {"className":"is-style-quiet"} -->
<p class="is-style-quiet"><?php esc_html_e( 'The rest of the menu changes with the market. These six stay all year.', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"bottom"} -->
<div class="wp-block-column is-vertically-aligned-bottom"></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"align":"full","className":"is-style-slider","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull is-style-slider"><!-- wp:group {"className":"kerbit-slide","style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group kerbit-slide"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/oysters.webp' ) ); ?>" alt="<?php esc_attr_e( 'Three baked oysters on salt in a round bowl', 'kerbit' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"kerbit-dish__line","style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
<div class="wp-block-group kerbit-dish__line"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><a href="#"><?php esc_html_e( 'Baked oysters', 'kerbit' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"kerbit-dish__price"} -->
<p class="kerbit-dish__price"><?php esc_html_e( '24 €', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Three of them on warm salt, with garlic butter.', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"kerbit-slide","style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group kerbit-slide"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/steak.webp' ) ); ?>" alt="<?php esc_attr_e( 'Sliced steak with butter, beans and tomatoes', 'kerbit' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"kerbit-dish__line","style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
<div class="wp-block-group kerbit-dish__line"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><a href="#"><?php esc_html_e( 'Sirloin for two', 'kerbit' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"kerbit-dish__price"} -->
<p class="kerbit-dish__price"><?php esc_html_e( '86 €', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Dry aged for forty days, carved at your table.', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"kerbit-slide","style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group kerbit-slide"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/octopus.webp' ) ); ?>" alt="<?php esc_attr_e( 'Grilled octopus on mashed potatoes, on a blue plate', 'kerbit' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"kerbit-dish__line","style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
<div class="wp-block-group kerbit-dish__line"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><a href="#"><?php esc_html_e( 'Octopus from the grill', 'kerbit' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"kerbit-dish__price"} -->
<p class="kerbit-dish__price"><?php esc_html_e( '32 €', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Crisp outside, on mashed potatoes with olive oil.', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"kerbit-slide","style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group kerbit-slide"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/pasta.webp' ) ); ?>" alt="<?php esc_attr_e( 'Pasta with baked tomatoes and basil beside a glass of white wine', 'kerbit' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"kerbit-dish__line","style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
<div class="wp-block-group kerbit-dish__line"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><a href="#"><?php esc_html_e( 'Pasta with tomatoes', 'kerbit' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"kerbit-dish__price"} -->
<p class="kerbit-dish__price"><?php esc_html_e( '19 €', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Baked tomatoes, spinach and basil.', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"kerbit-slide","style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group kerbit-slide"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/drink.webp' ) ); ?>" alt="<?php esc_attr_e( 'Amber drink with a large round piece of ice and lemon peel', 'kerbit' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"kerbit-dish__line","style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
<div class="wp-block-group kerbit-dish__line"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><a href="#"><?php esc_html_e( 'Oak and orange', 'kerbit' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"kerbit-dish__price"} -->
<p class="kerbit-dish__price"><?php esc_html_e( '14 €', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Whisky, smoked orange and one large piece of ice.', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"kerbit-slide","style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group kerbit-slide"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/lemon.webp' ) ); ?>" alt="<?php esc_attr_e( 'Hands pressing a lemon into a steel cup', 'kerbit' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"kerbit-dish__line","style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
<div class="wp-block-group kerbit-dish__line"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><a href="#"><?php esc_html_e( 'Lemon and verjuice', 'kerbit' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"kerbit-dish__price"} -->
<p class="kerbit-dish__price"><?php esc_html_e( '8 €', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Pressed when you order, without alcohol.', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
