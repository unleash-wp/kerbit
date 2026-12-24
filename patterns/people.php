<?php
/**
 * Title: The people in the house
 * Slug: kerbit/people
 * Categories: kerbit-sections, team, about
 * Description: A large picture with a text and three people below. The pictures show what each of them looks after. Replace them with portraits if you like.
 * Viewport width: 1400
 *
 * @package Kerbit
 */

?>
<!-- wp:group {"align":"full","className":"kerbit-section","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull kerbit-section"><!-- wp:media-text {"align":"wide","mediaType":"image","mediaWidth":55,"verticalAlignment":"center","imageFill":false} -->
<div class="wp-block-media-text alignwide is-stacked-on-mobile is-vertically-aligned-center" style="grid-template-columns:55% auto"><figure class="wp-block-media-text__media"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/kitchen.webp' ) ); ?>" alt="<?php esc_attr_e( 'Cook with gloves cutting octopus with scissors', 'kerbit' ); ?>"/></figure><div class="wp-block-media-text__content"><!-- wp:heading {"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'Tonight, we cook for you', 'kerbit' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Robin Hale lights the fire every morning and stays until the last plate has left the kitchen. It is open to the room, so come over and say hello.', 'kerbit' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"style":{"spacing":{"blockGap":"1rem"}}} -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Read about the house', 'kerbit' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div></div>
<!-- /wp:media-text -->

<!-- wp:group {"align":"wide","className":"kerbit-people","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide kerbit-people"><!-- wp:group {"style":{"spacing":{"blockGap":"0.25rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/pasta.webp' ) ); ?>" alt="<?php esc_attr_e( 'Pasta with baked tomatoes and basil beside a glass of white wine', 'kerbit' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Mina Reyes', 'kerbit' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-accent"} -->
<p class="is-style-accent"><?php esc_html_e( 'Sous chef', 'kerbit' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-quiet","style":{"spacing":{"margin":{"top":"0.75rem"}}}} -->
<p class="is-style-quiet" style="margin-top:0.75rem"><?php esc_html_e( 'Goes to the market at six in the morning and decides what goes on the menu.', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.25rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/candle.webp' ) ); ?>" alt="<?php esc_attr_e( 'Small candle in a ribbed glass in the dark', 'kerbit' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Sam Okoro', 'kerbit' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-accent"} -->
<p class="is-style-accent"><?php esc_html_e( 'Host', 'kerbit' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-quiet","style":{"spacing":{"margin":{"top":"0.75rem"}}}} -->
<p class="is-style-quiet" style="margin-top:0.75rem"><?php esc_html_e( 'Remembers your table, your name and how you like your steak.', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.25rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/lemon.webp' ) ); ?>" alt="<?php esc_attr_e( 'Hands pressing a lemon into a steel cup', 'kerbit' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Marco Silva', 'kerbit' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-accent"} -->
<p class="is-style-accent"><?php esc_html_e( 'Bar and wine', 'kerbit' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-quiet","style":{"spacing":{"margin":{"top":"0.75rem"}}}} -->
<p class="is-style-quiet" style="margin-top:0.75rem"><?php esc_html_e( 'Finds the right glass for you, also when you only want one.', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
