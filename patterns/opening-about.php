<?php
/**
 * Title: Page opening: About the house
 * Slug: kerbit/opening-about
 * Categories: kerbit-sections, banner
 * Description: Path, title and a short text on a low picture.
 * Viewport width: 1400
 *
 * @package Kerbit
 */

?>
<!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/logs.webp' ) ); ?>","dimRatio":0,"overlayColor":"smoke","isUserOverlayColor":true,"minHeight":28,"minHeightUnit":"rem","contentPosition":"bottom center","align":"full","className":"kerbit-hero kerbit-hero\u002d\u002dshort is-style-fade","textColor":"glow","layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull has-custom-content-position is-position-bottom-center kerbit-hero kerbit-hero--short is-style-fade has-glow-color has-text-color" style="min-height:28rem"><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/logs.webp' ) ); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-smoke-background-color has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:breadcrumbs {"separator":"›"} /-->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php esc_html_e( 'About the house', 'kerbit' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Everything we do begins at the fire. The kitchen stands in the middle of the room, so you can watch your plate being finished.', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->
