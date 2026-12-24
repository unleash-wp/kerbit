<?php
/**
 * Title: Gallery in a row
 * Slug: kerbit/gallery-slider
 * Categories: kerbit-sections, gallery
 * Description: Pictures of the same height in a row that moves sideways.
 * Viewport width: 1400
 *
 * @package Kerbit
 */

?>
<!-- wp:group {"align":"full","className":"kerbit-section","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull kerbit-section"><!-- wp:heading {"align":"wide","fontSize":"x-large"} -->
<h2 class="wp-block-heading alignwide has-x-large-font-size"><?php esc_html_e( 'A walk through the house', 'kerbit' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:gallery {"linkTo":"none","sizeSlug":"full","align":"wide","className":"is-style-slider"} -->
<figure class="wp-block-gallery alignwide has-nested-images columns-default is-cropped is-style-slider"><!-- wp:image {"lightbox":{"enabled":true},"sizeSlug":"full","linkDestination":"none"} -->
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
