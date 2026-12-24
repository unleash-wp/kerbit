<?php
/**
 * Title: Page not found
 * Slug: kerbit/hidden-404
 * Inserter: no
 *
 * @package Kerbit
 */

?>
<!-- wp:group {"tagName":"main","align":"full","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"constrained"}} -->
<main class="wp-block-group alignfull"><!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/candle.webp' ) ); ?>","dimRatio":0,"overlayColor":"smoke","isUserOverlayColor":true,"minHeight":40,"minHeightUnit":"rem","contentPosition":"bottom center","align":"full","className":"kerbit-hero is-style-fade","textColor":"glow","layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull has-custom-content-position is-position-bottom-center kerbit-hero is-style-fade has-glow-color has-text-color" style="min-height:40rem"><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/candle.webp' ) ); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-smoke-background-color has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php esc_html_e( 'This table is empty', 'kerbit' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'The page may have moved, or the address has a typo. Search for it or start again on the home page.', 'kerbit' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:search {"label":"<?php esc_attr_e( 'Search this site', 'kerbit' ); ?>","showLabel":false,"placeholder":"<?php esc_attr_e( 'Enter a word', 'kerbit' ); ?>","width":30,"widthUnit":"rem","buttonText":"<?php esc_attr_e( 'Search', 'kerbit' ); ?>"} /-->

<!-- wp:buttons {"style":{"spacing":{"blockGap":"1rem"}}} -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'To the home page', 'kerbit' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover --></main>
<!-- /wp:group -->
