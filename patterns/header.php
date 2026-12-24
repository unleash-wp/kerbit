<?php
/**
 * Title: Header with menu and button
 * Slug: kerbit/header
 * Categories: header
 * Description: Name of the site, the menu in the middle and a button.
 * Block Types: core/template-part/header
 * Viewport width: 1400
 *
 * @package Kerbit
 */

?>
<!-- wp:group {"align":"full","className":"kerbit-header","backgroundColor":"base","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull kerbit-header has-base-background-color has-background"><!-- wp:group {"align":"wide","className":"kerbit-header__inner","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide kerbit-header__inner"><!-- wp:group {"style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:site-logo {"width":48} /-->

<!-- wp:site-title {"level":0,"className":"is-style-leaf"} /--></div>
<!-- /wp:group -->

<!-- wp:navigation {"overlay":"navigation-overlay","className":"kerbit-header__nav","style":{"spacing":{"blockGap":"2rem"}},"layout":{"type":"flex","justifyContent":"center","flexWrap":"wrap"},"ariaLabel":"<?php esc_attr_e( 'Main menu', 'kerbit' ); ?>"} /-->

<!-- wp:buttons {"className":"kerbit-header__action"} -->
<div class="wp-block-buttons kerbit-header__action"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="tel:+431000000"><?php esc_html_e( 'Reserve a table', 'kerbit' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
