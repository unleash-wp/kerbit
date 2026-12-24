<?php
/**
 * Title: Address and opening hours
 * Slug: kerbit/find-us
 * Categories: kerbit-sections, contact
 * Description: Address, phone and email on the left, the hours of every day on the right.
 * Viewport width: 1400
 *
 * @package Kerbit
 */

?>
<!-- wp:group {"align":"full","className":"kerbit-section is-style-section-panel","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull kerbit-section is-style-section-panel"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'Find us', 'kerbit' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-quiet"} -->
<p class="is-style-quiet"><?php esc_html_e( 'Three minutes from the tram, through the red door. The entrance is step free. To reserve a table, call us and say how many you are and when you would like to come.', 'kerbit' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"default"}} -->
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
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="tel:+431000000"><?php esc_html_e( 'Call us', 'kerbit' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:table {"hasFixedLayout":false,"className":"is-style-hours"} -->
<figure class="wp-block-table is-style-hours"><table><tbody><tr><th scope="row"><?php esc_html_e( 'Monday', 'kerbit' ); ?></th><td><?php esc_html_e( 'Closed', 'kerbit' ); ?></td></tr><tr><th scope="row"><?php esc_html_e( 'Tuesday', 'kerbit' ); ?></th><td><?php esc_html_e( 'Closed', 'kerbit' ); ?></td></tr><tr><th scope="row"><?php esc_html_e( 'Wednesday', 'kerbit' ); ?></th><td><?php esc_html_e( '17:00 to 23:00', 'kerbit' ); ?></td></tr><tr><th scope="row"><?php esc_html_e( 'Thursday', 'kerbit' ); ?></th><td><?php esc_html_e( '17:00 to 23:00', 'kerbit' ); ?></td></tr><tr><th scope="row"><?php esc_html_e( 'Friday', 'kerbit' ); ?></th><td><?php esc_html_e( '17:00 to 00:30', 'kerbit' ); ?></td></tr><tr><th scope="row"><?php esc_html_e( 'Saturday', 'kerbit' ); ?></th><td><?php esc_html_e( '12:00 to 00:30', 'kerbit' ); ?></td></tr><tr><th scope="row"><?php esc_html_e( 'Sunday', 'kerbit' ); ?></th><td><?php esc_html_e( '12:00 to 21:00', 'kerbit' ); ?></td></tr></tbody></table></figure>
<!-- /wp:table --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
