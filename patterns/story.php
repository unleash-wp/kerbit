<?php
/**
 * Title: Text beside a picture
 * Slug: kerbit/story
 * Categories: kerbit-sections, about
 * Description: A heading and a paragraph with a picture on the right.
 * Viewport width: 1400
 *
 * @package Kerbit
 */

?>
<!-- wp:group {"align":"full","className":"kerbit-section","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull kerbit-section"><!-- wp:media-text {"align":"wide","mediaPosition":"right","mediaType":"image","mediaWidth":46,"verticalAlignment":"center","imageFill":false} -->
<div class="wp-block-media-text alignwide has-media-on-the-right is-stacked-on-mobile is-vertically-aligned-center" style="grid-template-columns:auto 46%"><div class="wp-block-media-text__content"><!-- wp:heading {"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'The sauce takes two days', 'kerbit' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Fire is quick, everything around it is slow. Our beef hangs for forty days, the bones simmer for two days, and the oak dries behind the house for two years before we burn it.', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div><figure class="wp-block-media-text__media"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/steak.webp' ) ); ?>" alt="<?php esc_attr_e( 'Sliced steak with butter, beans and tomatoes', 'kerbit' ); ?>"/></figure></div>
<!-- /wp:media-text --></div>
<!-- /wp:group -->
