<?php
/**
 * Title: What we serve, as large links
 * Slug: kerbit/courses
 * Categories: kerbit-sections, services
 * Description: Four large links. On a wide screen each link shows its own picture.
 * Viewport width: 1400
 *
 * @package Kerbit
 */

?>
<!-- wp:group {"align":"full","className":"kerbit-section","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull kerbit-section"><!-- wp:heading {"align":"wide","fontSize":"x-large"} -->
<h2 class="wp-block-heading alignwide has-x-large-font-size"><?php esc_html_e( 'What we serve', 'kerbit' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"align":"wide","className":"kerbit-courses","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide kerbit-courses"><!-- wp:group {"className":"kerbit-courses__item","layout":{"type":"default"}} -->
<div class="wp-block-group kerbit-courses__item"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/oysters.webp' ) ); ?>" alt="<?php esc_attr_e( 'Three baked oysters on salt in a round bowl', 'kerbit' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3,"fontSize":"side"} -->
<h3 class="wp-block-heading has-side-font-size"><a href="#"><?php esc_html_e( 'Small plates', 'kerbit' ); ?></a></h3>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"kerbit-courses__item","layout":{"type":"default"}} -->
<div class="wp-block-group kerbit-courses__item"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/steak.webp' ) ); ?>" alt="<?php esc_attr_e( 'Sliced steak with butter, beans and tomatoes', 'kerbit' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3,"fontSize":"side"} -->
<h3 class="wp-block-heading has-side-font-size"><a href="#"><?php esc_html_e( 'From the fire', 'kerbit' ); ?></a></h3>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"kerbit-courses__item","layout":{"type":"default"}} -->
<div class="wp-block-group kerbit-courses__item"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/octopus.webp' ) ); ?>" alt="<?php esc_attr_e( 'Grilled octopus on mashed potatoes, on a blue plate', 'kerbit' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3,"fontSize":"side"} -->
<h3 class="wp-block-heading has-side-font-size"><a href="#"><?php esc_html_e( 'From the sea', 'kerbit' ); ?></a></h3>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"kerbit-courses__item","layout":{"type":"default"}} -->
<div class="wp-block-group kerbit-courses__item"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/cellar.webp' ) ); ?>" alt="<?php esc_attr_e( 'Wine cellar with a long row of oak barrels', 'kerbit' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3,"fontSize":"side"} -->
<h3 class="wp-block-heading has-side-font-size"><a href="#"><?php esc_html_e( 'Cellar and bar', 'kerbit' ); ?></a></h3>
<!-- /wp:heading --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
