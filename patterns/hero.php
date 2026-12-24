<?php
/**
 * Title: Opening with a large picture
 * Slug: kerbit/hero
 * Categories: kerbit-sections, banner, featured
 * Description: A picture that comes out of the dark, with a title, a sentence and two buttons.
 * Viewport width: 1400
 *
 * @package Kerbit
 */

?>
<!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/fire.webp' ) ); ?>","dimRatio":0,"overlayColor":"smoke","isUserOverlayColor":true,"minHeight":68,"minHeightUnit":"vh","contentPosition":"bottom center","align":"full","className":"kerbit-hero is-style-fade","textColor":"glow","layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull has-custom-content-position is-position-bottom-center kerbit-hero is-style-fade has-glow-color has-text-color" style="min-height:68vh"><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/fire.webp' ) ); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-smoke-background-color has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php esc_html_e( 'Oak, fire and time', 'kerbit' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'A restaurant in Vienna with an open oak fire, lit hours before you come. The table is yours for the whole evening.', 'kerbit' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"style":{"spacing":{"blockGap":"1rem"}}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="tel:+431000000"><?php esc_html_e( 'Reserve a table', 'kerbit' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'See the menu', 'kerbit' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->
