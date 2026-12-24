<?php
/**
 * Title: Gallery as a mosaic
 * Slug: kerbit/gallery
 * Categories: kerbit-sections, gallery
 * Description: Six pictures in different sizes. A click makes them large.
 * Viewport width: 1400
 *
 * @package Kerbit
 */

?>
<!-- wp:group {"align":"full","className":"kerbit-section","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull kerbit-section"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:heading {"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'An evening with us', 'kerbit' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-quiet"} -->
<p class="is-style-quiet"><?php esc_html_e( 'From the first glass to the last ember.', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:gallery {"linkTo":"none","sizeSlug":"full","align":"wide","className":"is-style-mosaic"} -->
<figure class="wp-block-gallery alignwide has-nested-images columns-default is-cropped is-style-mosaic"><!-- wp:image {"lightbox":{"enabled":true},"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/table.webp' ) ); ?>" alt="<?php esc_attr_e( 'Long wooden table with folded red napkins under warm light', 'kerbit' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:image {"lightbox":{"enabled":true},"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/drink.webp' ) ); ?>" alt="<?php esc_attr_e( 'Amber drink with a large round piece of ice and lemon peel', 'kerbit' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:image {"lightbox":{"enabled":true},"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/candle.webp' ) ); ?>" alt="<?php esc_attr_e( 'Small candle in a ribbed glass in the dark', 'kerbit' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:image {"lightbox":{"enabled":true},"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/oysters.webp' ) ); ?>" alt="<?php esc_attr_e( 'Three baked oysters on salt in a round bowl', 'kerbit' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:image {"lightbox":{"enabled":true},"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/bar.webp' ) ); ?>" alt="<?php esc_attr_e( 'Glass with a clear drink and violet flowers on the bar', 'kerbit' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:image {"lightbox":{"enabled":true},"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/cellar.webp' ) ); ?>" alt="<?php esc_attr_e( 'Wine cellar with a long row of oak barrels', 'kerbit' ); ?>"/></figure>
<!-- /wp:image --></figure>
<!-- /wp:gallery --></div>
<!-- /wp:group -->
