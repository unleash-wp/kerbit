<?php
/**
 * Title: Quote on a picture
 * Slug: kerbit/quote
 * Categories: kerbit-sections, testimonials
 * Description: A large sentence at the foot of a wide picture.
 * Viewport width: 1400
 *
 * @package Kerbit
 */

?>
<!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/chandelier.webp' ) ); ?>","minHeight":70,"minHeightUnit":"vh","gradient":"shade-start","contentPosition":"bottom center","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|50"}}},"textColor":"glow","layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull has-custom-content-position is-position-bottom-center has-glow-color has-text-color" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--50);min-height:70vh"><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/chandelier.webp' ) ); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim wp-block-cover__gradient-background has-background-gradient has-shade-start-gradient-background"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"align":"wide","layout":{"type":"constrained","contentSize":"44rem","justifyContent":"left"}} -->
<div class="wp-block-group alignwide"><!-- wp:quote {"className":"is-style-statement"} -->
<blockquote class="wp-block-quote is-style-statement"><!-- wp:paragraph -->
<p><?php esc_html_e( 'Good food needs time, and so do good evenings.', 'kerbit' ); ?></p>
<!-- /wp:paragraph --><cite><?php esc_html_e( 'The kitchen', 'kerbit' ); ?></cite></blockquote>
<!-- /wp:quote --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->
