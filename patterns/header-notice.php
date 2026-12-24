<?php
/**
 * Title: Header with a notice
 * Slug: kerbit/header-notice
 * Categories: header
 * Description: A line for news above the menu.
 * Block Types: core/template-part/header
 * Viewport width: 1400
 *
 * @package Kerbit
 */

?>
<!-- wp:group {"align":"full","className":"is-style-section-accent","style":{"spacing":{"padding":{"top":"0.75rem","bottom":"0.75rem"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-section-accent" style="padding-top:0.75rem;padding-bottom:0.75rem"><!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}},"fontSize":"small"} -->
<p class="has-text-align-center has-small-font-size"><?php esc_html_e( 'The kitchen is closed from 24 December to 6 January.', 'kerbit' ); ?> <a href="#"><?php esc_html_e( 'See our opening hours', 'kerbit' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"kerbit-header","style":{"position":{"type":"sticky","top":"0px"}},"backgroundColor":"base","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull kerbit-header has-base-background-color has-background"><!-- wp:group {"align":"wide","className":"kerbit-header__inner","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide kerbit-header__inner"><!-- wp:group {"style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:site-logo {"width":48} /-->

<!-- wp:site-title {"level":0,"className":"is-style-leaf"} /--></div>
<!-- /wp:group -->

<!-- wp:navigation {"overlay":"navigation-overlay","className":"kerbit-header__nav","style":{"spacing":{"blockGap":"clamp(1rem, 2vw, 2rem)"}},"layout":{"type":"flex","justifyContent":"center","flexWrap":"wrap"},"ariaLabel":"<?php esc_attr_e( 'Main menu', 'kerbit' ); ?>"} /-->

<!-- wp:group {"className":"kerbit-header__end","style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group kerbit-header__end"><!-- wp:search {"label":"<?php esc_attr_e( 'Search', 'kerbit' ); ?>","showLabel":false,"placeholder":"<?php esc_attr_e( 'Search this site', 'kerbit' ); ?>","buttonText":"<?php esc_attr_e( 'Search', 'kerbit' ); ?>","buttonPosition":"button-only","buttonUseIcon":true,"className":"kerbit-header__search"} /-->

<!-- wp:buttons {"className":"kerbit-header__action"} -->
<div class="wp-block-buttons kerbit-header__action"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="tel:+431000000"><?php esc_html_e( 'Reserve a table', 'kerbit' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
