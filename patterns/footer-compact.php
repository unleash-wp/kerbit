<?php
/**
 * Title: Footer, compact
 * Slug: kerbit/footer-compact
 * Categories: footer
 * Description: One line with the name of the site and the legal pages.
 * Block Types: core/template-part/footer
 * Viewport width: 1400
 *
 * @package Kerbit
 */

?>
<!-- wp:group {"align":"full","className":"kerbit-footer is-style-section-panel kerbit-footer\u002d\u002dcompact","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull kerbit-footer is-style-section-panel kerbit-footer--compact"><!-- wp:group {"align":"wide","className":"kerbit-footer__end","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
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
