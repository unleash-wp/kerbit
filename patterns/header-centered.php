<?php
/**
 * Title: Header with everything in the middle
 * Slug: kerbit/header-centered
 * Categories: header
 * Description: Name of the site above the menu.
 * Block Types: core/template-part/header
 * Viewport width: 1400
 *
 * @package Kerbit
 */

?>
<!-- wp:group {"align":"full","className":"kerbit-header","backgroundColor":"base","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull kerbit-header has-base-background-color has-background"><!-- wp:group {"align":"wide","className":"kerbit-header__inner kerbit-header__inner\u002d\u002dcentered","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide kerbit-header__inner kerbit-header__inner--centered"><!-- wp:group {"style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:site-logo {"width":48} /-->

<!-- wp:site-title {"level":0,"className":"is-style-leaf"} /--></div>
<!-- /wp:group -->

<!-- wp:navigation {"overlay":"navigation-overlay","className":"kerbit-header__nav","style":{"spacing":{"blockGap":"2rem"}},"layout":{"type":"flex","justifyContent":"center","flexWrap":"wrap"},"ariaLabel":"<?php esc_attr_e( 'Main menu', 'kerbit' ); ?>"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
