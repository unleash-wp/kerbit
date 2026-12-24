<?php
/**
 * Title: Menu on small screens
 * Slug: kerbit/navigation-overlay
 * Categories: navigation
 * Description: Name of the site, the menu, the address and a button on a sheet at the side.
 * Block Types: core/template-part/navigation-overlay
 * Viewport width: 420
 *
 * @package Kerbit
 */

?>
<!-- wp:group {"className":"kerbit-overlay","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"backgroundColor":"base","textColor":"contrast","layout":{"type":"default"}} -->
<div class="wp-block-group kerbit-overlay has-contrast-color has-base-background-color has-text-color has-background"><!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group"><!-- wp:site-title {"level":0,"className":"is-style-leaf"} /-->

<!-- wp:navigation-overlay-close /--></div>
<!-- /wp:group -->

<!-- wp:navigation {"overlayMenu":"never","layout":{"type":"flex","orientation":"vertical"},"ariaLabel":"<?php esc_attr_e( 'Main menu', 'kerbit' ); ?>"} /-->

<!-- wp:group {"className":"kerbit-overlay__end","layout":{"type":"default"}} -->
<div class="wp-block-group kerbit-overlay__end"><!-- wp:group {"style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"core/map-marker","style":{"dimensions":{"width":"1.5rem"}}} /-->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Example Street 12', 'kerbit' ); ?><br><?php esc_html_e( '1070 Vienna', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"core/mobile","style":{"dimensions":{"width":"1.5rem"}}} /-->

<!-- wp:paragraph -->
<p><a href="tel:+431000000"><?php esc_html_e( '+43 1 000 00 00', 'kerbit' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"core/envelope","style":{"dimensions":{"width":"1.5rem"}}} /-->

<!-- wp:paragraph -->
<p><a href="mailto:hello@example.com"><?php esc_html_e( 'hello@example.com', 'kerbit' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:buttons {"style":{"spacing":{"blockGap":"1rem"}}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="tel:+431000000"><?php esc_html_e( 'Reserve a table', 'kerbit' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
