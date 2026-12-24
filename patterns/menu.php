<?php
/**
 * Title: The whole menu with prices
 * Slug: kerbit/menu
 * Categories: kerbit-sections, services
 * Description: Four courses with pictures, dishes, prices and allergens. The links at the top lead to the courses.
 * Viewport width: 1400
 *
 * @package Kerbit
 */

?>
<!-- wp:group {"align":"full","className":"kerbit-section","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull kerbit-section"><!-- wp:group {"align":"wide","className":"kerbit-menu is-style-section-panel","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide kerbit-menu is-style-section-panel"><!-- wp:group {"tagName":"nav","className":"kerbit-menu__links","style":{"spacing":{"blockGap":"0.5rem 2rem"}},"layout":{"type":"flex","flexWrap":"wrap"},"ariaLabel":"<?php esc_attr_e( 'Courses', 'kerbit' ); ?>"} -->
<nav aria-label="<?php esc_attr_e( 'Courses', 'kerbit' ); ?>" class="wp-block-group kerbit-menu__links"><!-- wp:paragraph -->
<p><a href="#small-plates"><?php esc_html_e( 'Small plates', 'kerbit' ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="#from-the-fire"><?php esc_html_e( 'From the fire', 'kerbit' ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="#from-the-sea"><?php esc_html_e( 'From the sea', 'kerbit' ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="#cellar-and-bar"><?php esc_html_e( 'Cellar and bar', 'kerbit' ); ?></a></p>
<!-- /wp:paragraph --></nav>
<!-- /wp:group -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|60"}}},"anchor":"small-plates"} -->
<div class="wp-block-columns" id="small-plates"><!-- wp:column {"width":"33.33%"} -->
<div class="wp-block-column" style="flex-basis:33.33%"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Small plates', 'kerbit' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kerbit-menu__picture"} -->
<figure class="wp-block-image size-full kerbit-menu__picture"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/oysters.webp' ) ); ?>" alt="<?php esc_attr_e( 'Three baked oysters on salt in a round bowl', 'kerbit' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"is-style-quiet"} -->
<p class="is-style-quiet"><?php esc_html_e( 'Made to share, or to begin with.', 'kerbit' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"kerbit-dishes","style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group kerbit-dishes"><!-- wp:group {"className":"kerbit-dish","style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group kerbit-dish"><!-- wp:group {"className":"kerbit-dish__line","style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
<div class="wp-block-group kerbit-dish__line"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Baked oysters', 'kerbit' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"kerbit-dish__price"} -->
<p class="kerbit-dish__price"><?php esc_html_e( '24 €', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Three of them on warm salt, with garlic butter.', 'kerbit' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-quiet","fontSize":"small"} -->
<p class="is-style-quiet has-small-font-size"><?php esc_html_e( 'Contains milk, mollusks', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"kerbit-dish","style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group kerbit-dish"><!-- wp:group {"className":"kerbit-dish__line","style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
<div class="wp-block-group kerbit-dish__line"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Beef tartare', 'kerbit' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"kerbit-dish__price"} -->
<p class="kerbit-dish__price"><?php esc_html_e( '28 €', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Cut by hand, with egg yolk and pickled onion.', 'kerbit' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-quiet","fontSize":"small"} -->
<p class="is-style-quiet has-small-font-size"><?php esc_html_e( 'Contains egg, mustard', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"kerbit-dish","style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group kerbit-dish"><!-- wp:group {"className":"kerbit-dish__line","style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
<div class="wp-block-group kerbit-dish__line"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Pasta with tomatoes', 'kerbit' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"kerbit-dish__price"} -->
<p class="kerbit-dish__price"><?php esc_html_e( '19 €', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Baked tomatoes, spinach and basil.', 'kerbit' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-quiet","fontSize":"small"} -->
<p class="is-style-quiet has-small-font-size"><?php esc_html_e( 'Vegetarian. Contains gluten, milk', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"kerbit-dish","style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group kerbit-dish"><!-- wp:group {"className":"kerbit-dish__line","style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
<div class="wp-block-group kerbit-dish__line"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Leeks from the embers', 'kerbit' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"kerbit-dish__price"} -->
<p class="kerbit-dish__price"><?php esc_html_e( '16 €', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Burnt outside, soft inside, with hazelnut and mustard.', 'kerbit' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-quiet","fontSize":"small"} -->
<p class="is-style-quiet has-small-font-size"><?php esc_html_e( 'Vegan. Contains tree nuts, mustard', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|60"}}},"anchor":"from-the-fire"} -->
<div class="wp-block-columns" id="from-the-fire"><!-- wp:column {"width":"33.33%"} -->
<div class="wp-block-column" style="flex-basis:33.33%"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'From the fire', 'kerbit' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kerbit-menu__picture"} -->
<figure class="wp-block-image size-full kerbit-menu__picture"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/steak.webp' ) ); ?>" alt="<?php esc_attr_e( 'Sliced steak with butter, beans and tomatoes', 'kerbit' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"is-style-quiet"} -->
<p class="is-style-quiet"><?php esc_html_e( 'Everything here has met the oak embers, some of it for hours.', 'kerbit' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"kerbit-dishes","style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group kerbit-dishes"><!-- wp:group {"className":"kerbit-dish","style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group kerbit-dish"><!-- wp:group {"className":"kerbit-dish__line","style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
<div class="wp-block-group kerbit-dish__line"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Sirloin for two', 'kerbit' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"kerbit-dish__price"} -->
<p class="kerbit-dish__price"><?php esc_html_e( '86 €', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Dry aged for forty days, carved at your table.', 'kerbit' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-quiet","fontSize":"small"} -->
<p class="is-style-quiet has-small-font-size"><?php esc_html_e( 'Contains milk', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"kerbit-dish","style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group kerbit-dish"><!-- wp:group {"className":"kerbit-dish__line","style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
<div class="wp-block-group kerbit-dish__line"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Rib of beef', 'kerbit' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"kerbit-dish__price"} -->
<p class="kerbit-dish__price"><?php esc_html_e( '54 €', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'From the bone, with smoked salt and bone marrow.', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"kerbit-dish","style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group kerbit-dish"><!-- wp:group {"className":"kerbit-dish__line","style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
<div class="wp-block-group kerbit-dish__line"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Lamb shank', 'kerbit' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"kerbit-dish__price"} -->
<p class="kerbit-dish__price"><?php esc_html_e( '46 €', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Cooked slowly for a whole night, with peppers and mash.', 'kerbit' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-quiet","fontSize":"small"} -->
<p class="is-style-quiet has-small-font-size"><?php esc_html_e( 'Contains milk, celery, sulfites', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"kerbit-dish","style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group kerbit-dish"><!-- wp:group {"className":"kerbit-dish__line","style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
<div class="wp-block-group kerbit-dish__line"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Cabbage from the embers', 'kerbit' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"kerbit-dish__price"} -->
<p class="kerbit-dish__price"><?php esc_html_e( '26 €', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Roasted whole until sweet, with brown butter, sesame and lemon.', 'kerbit' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-quiet","fontSize":"small"} -->
<p class="is-style-quiet has-small-font-size"><?php esc_html_e( 'Vegetarian. Contains milk, sesame', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|60"}}},"anchor":"from-the-sea"} -->
<div class="wp-block-columns" id="from-the-sea"><!-- wp:column {"width":"33.33%"} -->
<div class="wp-block-column" style="flex-basis:33.33%"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'From the sea', 'kerbit' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kerbit-menu__picture"} -->
<figure class="wp-block-image size-full kerbit-menu__picture"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/octopus.webp' ) ); ?>" alt="<?php esc_attr_e( 'Grilled octopus on mashed potatoes, on a blue plate', 'kerbit' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"is-style-quiet"} -->
<p class="is-style-quiet"><?php esc_html_e( 'What the boats brought in, cooked as little as possible.', 'kerbit' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"kerbit-dishes","style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group kerbit-dishes"><!-- wp:group {"className":"kerbit-dish","style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group kerbit-dish"><!-- wp:group {"className":"kerbit-dish__line","style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
<div class="wp-block-group kerbit-dish__line"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Octopus from the grill', 'kerbit' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"kerbit-dish__price"} -->
<p class="kerbit-dish__price"><?php esc_html_e( '32 €', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Crisp outside, on mashed potatoes with olive oil.', 'kerbit' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-quiet","fontSize":"small"} -->
<p class="is-style-quiet has-small-font-size"><?php esc_html_e( 'Contains mollusks, milk', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"kerbit-dish","style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group kerbit-dish"><!-- wp:group {"className":"kerbit-dish__line","style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
<div class="wp-block-group kerbit-dish__line"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Whole fish of the day', 'kerbit' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"kerbit-dish__price"} -->
<p class="kerbit-dish__price"><?php esc_html_e( 'On request', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'For two, grilled on the bone. We show it to you before we cook it.', 'kerbit' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-quiet","fontSize":"small"} -->
<p class="is-style-quiet has-small-font-size"><?php esc_html_e( 'Contains fish', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"kerbit-dish","style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group kerbit-dish"><!-- wp:group {"className":"kerbit-dish__line","style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
<div class="wp-block-group kerbit-dish__line"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><s><?php esc_html_e( 'Mussels in white wine', 'kerbit' ); ?></s></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"kerbit-dish__price"} -->
<p class="kerbit-dish__price"><s><?php esc_html_e( '24 €', 'kerbit' ); ?></s></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Shallots, garlic, parsley.', 'kerbit' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-accent"} -->
<p class="is-style-accent"><?php esc_html_e( 'Sold out. Back on Thursday', 'kerbit' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-quiet","fontSize":"small"} -->
<p class="is-style-quiet has-small-font-size"><?php esc_html_e( 'Contains sulfites, mollusks', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|60"}}},"anchor":"cellar-and-bar"} -->
<div class="wp-block-columns" id="cellar-and-bar"><!-- wp:column {"width":"33.33%"} -->
<div class="wp-block-column" style="flex-basis:33.33%"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Cellar and bar', 'kerbit' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kerbit-menu__picture"} -->
<figure class="wp-block-image size-full kerbit-menu__picture"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/drink.webp' ) ); ?>" alt="<?php esc_attr_e( 'Amber drink with a large round piece of ice and lemon peel', 'kerbit' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"is-style-quiet"} -->
<p class="is-style-quiet"><?php esc_html_e( 'Wines from growers we visit, and a few drinks of our own.', 'kerbit' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"kerbit-dishes","style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group kerbit-dishes"><!-- wp:group {"className":"kerbit-dish","style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group kerbit-dish"><!-- wp:group {"className":"kerbit-dish__line","style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
<div class="wp-block-group kerbit-dish__line"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Oak and orange', 'kerbit' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"kerbit-dish__price"} -->
<p class="kerbit-dish__price"><?php esc_html_e( '14 €', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Whisky, smoked orange and one large piece of ice.', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"kerbit-dish","style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group kerbit-dish"><!-- wp:group {"className":"kerbit-dish__line","style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
<div class="wp-block-group kerbit-dish__line"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Blaufränkisch', 'kerbit' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"kerbit-dish__price"} -->
<p class="kerbit-dish__price"><?php esc_html_e( 'Glass 12 €, bottle 68 €', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Dark cherry and pepper, two years in the barrel.', 'kerbit' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-quiet","fontSize":"small"} -->
<p class="is-style-quiet has-small-font-size"><?php esc_html_e( 'Contains sulfites', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"kerbit-dish","style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group kerbit-dish"><!-- wp:group {"className":"kerbit-dish__line","style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
<div class="wp-block-group kerbit-dish__line"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Grüner Veltliner', 'kerbit' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"kerbit-dish__price"} -->
<p class="kerbit-dish__price"><?php esc_html_e( 'Glass 9.50 €, bottle 54 €', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Dry, green apple, a little salt.', 'kerbit' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-quiet","fontSize":"small"} -->
<p class="is-style-quiet has-small-font-size"><?php esc_html_e( 'Contains sulfites', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"kerbit-dish","style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group kerbit-dish"><!-- wp:group {"className":"kerbit-dish__line","style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
<div class="wp-block-group kerbit-dish__line"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Lemon and verjuice', 'kerbit' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"kerbit-dish__price"} -->
<p class="kerbit-dish__price"><?php esc_html_e( '8 €', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Pressed when you order, without alcohol.', 'kerbit' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-quiet","fontSize":"small"} -->
<p class="is-style-quiet has-small-font-size"><?php esc_html_e( 'Vegan', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:paragraph {"className":"is-style-quiet","style":{"border":{"top":{"color":"var:preset|color|line","width":"1px"}},"spacing":{"padding":{"top":"var:preset|spacing|40"}}},"fontSize":"small"} -->
<p class="is-style-quiet has-small-font-size" style="border-top-color:var(--wp--preset--color--line);border-top-width:1px;padding-top:var(--wp--preset--spacing--40)"><?php esc_html_e( 'Tell us about allergies before you order. All prices include service.', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
