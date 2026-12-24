<?php
/**
 * Title: Footer with columns
 * Slug: kerbit/footer
 * Categories: footer
 * Description: Name of the site, two menus, the address and a last line.
 * Block Types: core/template-part/footer
 * Viewport width: 1400
 *
 * @package Kerbit
 */

?>
<!-- wp:group {"align":"full","className":"kerbit-footer is-style-section-panel","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull kerbit-footer is-style-section-panel"><!-- wp:group {"align":"wide","className":"kerbit-footer__main","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide kerbit-footer__main"><!-- wp:group {"style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:site-title {"level":0,"className":"is-style-leaf"} /-->

<!-- wp:site-tagline /-->

<!-- wp:social-links {"className":"is-style-plain"} -->
<ul class="wp-block-social-links is-style-plain"><!-- wp:social-link {"url":"https://www.instagram.com/","service":"instagram"} /-->

<!-- wp:social-link {"url":"https://www.facebook.com/","service":"facebook"} /--></ul>
<!-- /wp:social-links --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"1.25rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"className":"kerbit-footer__label","style":{"typography":{"fontWeight":"500","letterSpacing":"0"}},"fontSize":"small","fontFamily":"body"} -->
<h2 class="wp-block-heading kerbit-footer__label has-body-font-family has-small-font-size" style="font-weight:500;letter-spacing:0"><?php esc_html_e( 'Explore', 'kerbit' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:navigation {"overlayMenu":"never","style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"flex","orientation":"vertical"},"ariaLabel":"<?php esc_attr_e( 'Explore', 'kerbit' ); ?>"} -->
<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Menu', 'kerbit' ); ?>","url":"#"} /-->

<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'About the house', 'kerbit' ); ?>","url":"#"} /-->

<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Journal', 'kerbit' ); ?>","url":"#"} /-->

<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Visit and parties', 'kerbit' ); ?>","url":"#"} /-->
<!-- /wp:navigation --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"1.25rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"className":"kerbit-footer__label","style":{"typography":{"fontWeight":"500","letterSpacing":"0"}},"fontSize":"small","fontFamily":"body"} -->
<h2 class="wp-block-heading kerbit-footer__label has-body-font-family has-small-font-size" style="font-weight:500;letter-spacing:0"><?php esc_html_e( 'On the menu', 'kerbit' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:navigation {"overlayMenu":"never","style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"flex","orientation":"vertical"},"ariaLabel":"<?php esc_attr_e( 'On the menu', 'kerbit' ); ?>"} -->
<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Small plates', 'kerbit' ); ?>","url":"#"} /-->

<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'From the fire', 'kerbit' ); ?>","url":"#"} /-->

<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'From the sea', 'kerbit' ); ?>","url":"#"} /-->

<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Cellar and bar', 'kerbit' ); ?>","url":"#"} /-->
<!-- /wp:navigation --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"1.25rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"className":"kerbit-footer__label","style":{"typography":{"fontWeight":"500","letterSpacing":"0"}},"fontSize":"small","fontFamily":"body"} -->
<h2 class="wp-block-heading kerbit-footer__label has-body-font-family has-small-font-size" style="font-weight:500;letter-spacing:0"><?php esc_html_e( 'Find us', 'kerbit' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"default"}} -->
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
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"core/scheduled","style":{"dimensions":{"width":"1.5rem"}}} /-->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Open from Wednesday to Sunday', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","className":"kerbit-footer__end","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide kerbit-footer__end"><!-- wp:group {"style":{"spacing":{"blockGap":"0.25rem"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:paragraph -->
<p>©</p>
<!-- /wp:paragraph -->

<!-- wp:site-title {"level":0,"fontSize":"small","fontFamily":"body"} /--></div>
<!-- /wp:group -->

<!-- wp:navigation {"overlayMenu":"never","style":{"spacing":{"blockGap":"1.5rem"}},"layout":{"type":"flex"},"ariaLabel":"<?php esc_attr_e( 'Legal', 'kerbit' ); ?>"} -->
<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Legal notice', 'kerbit' ); ?>","url":"#"} /-->

<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Privacy policy', 'kerbit' ); ?>","url":"#"} /-->
<!-- /wp:navigation --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
