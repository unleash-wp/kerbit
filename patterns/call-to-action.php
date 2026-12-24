<?php
/**
 * Title: Call to action with a picture
 * Slug: kerbit/call-to-action
 * Categories: kerbit-sections, call-to-action
 * Description: A heading, a text and a button beside a picture that fades into the ground.
 * Viewport width: 1400
 *
 * @package Kerbit
 */

?>
<!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/bar.webp' ) ); ?>","dimRatio":0,"overlayColor":"smoke","isUserOverlayColor":true,"minHeight":32,"minHeightUnit":"rem","align":"full","className":"is-style-fade","textColor":"glow","layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull is-style-fade has-glow-color has-text-color" style="min-height:32rem"><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/bar.webp' ) ); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-smoke-background-color has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"constrained","contentSize":"30rem","justifyContent":"left"}} -->
<div class="wp-block-group alignwide"><!-- wp:heading {"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'Stay for one more glass', 'kerbit' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Our wines come from small growers, and every one of them is also poured by the glass. Ask us which one suits the end of your evening.', 'kerbit' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"style":{"spacing":{"blockGap":"1rem"}}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'See the wines', 'kerbit' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->
