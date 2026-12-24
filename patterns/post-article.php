<?php
/**
 * Title: Long article
 * Slug: kerbit/post-article
 * Categories: kerbit-pages, posts
 * Description: Facts, pictures, quote, gallery, table, steps, questions and an invitation.
 * Block Types: core/post-content
 * Post Types: post
 * Viewport width: 1000
 *
 * @package Kerbit
 */

?>
<!-- wp:paragraph {"className":"is-style-lead"} -->
<p class="is-style-lead"><?php esc_html_e( 'The first guests arrive at five. The fire has been burning since ten in the morning. We followed our kitchen from the first log to the last plate.', 'kerbit' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"kerbit-facts-line","style":{"spacing":{"blockGap":{"top":"0.75rem","left":"2rem"}}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group kerbit-facts-line"><!-- wp:group {"style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"core/scheduled","style":{"dimensions":{"width":"1.5rem"}}} /-->

<!-- wp:paragraph -->
<p><?php esc_html_e( '14 hours', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"core/people","style":{"dimensions":{"width":"1.5rem"}}} /-->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Six cooks', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"core/store","style":{"dimensions":{"width":"1.5rem"}}} /-->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Beech and oak', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"core/calendar","style":{"dimensions":{"width":"1.5rem"}}} /-->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Wednesday to Sunday', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:heading -->
<h2 class="wp-block-heading" id="ten-in-the-morning"><?php esc_html_e( 'Ten in the morning', 'kerbit' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Lukas lights the fire with thin beech sticks. They burn fast and leave little ash. The thick oak logs follow an hour later, because they give the steady heat we need in the evening.', 'kerbit' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Nobody cooks over flames here. We wait until the wood has turned into embers, and that takes patience.', 'kerbit' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:image {"lightbox":{"enabled":true},"aspectRatio":"3/2","scale":"cover","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/logs.webp' ) ); ?>" alt="<?php esc_attr_e( 'Stacked logs of firewood', 'kerbit' ); ?>" style="aspect-ratio:3/2;object-fit:cover"/><figcaption class="wp-element-caption"><?php esc_html_e( 'Our wood dries for two years before we use it.', 'kerbit' ); ?></figcaption></figure>
<!-- /wp:image -->

<!-- wp:heading -->
<h2 class="wp-block-heading" id="what-the-embers-can-do"><?php esc_html_e( 'What the embers can do', 'kerbit' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Near the middle a steak needs only minutes. At the edge an onion may stay for four hours. The whole kitchen moves around this difference.', 'kerbit' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:media-text {"mediaType":"image","className":"kerbit-aside-picture"} -->
<div class="wp-block-media-text is-stacked-on-mobile kerbit-aside-picture"><figure class="wp-block-media-text__media"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/kitchen.webp' ) ); ?>" alt="<?php esc_attr_e( 'Cooks at work in the kitchen', 'kerbit' ); ?>"/></figure><div class="wp-block-media-text__content"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Everyone knows every station', 'kerbit' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'We change places each week. Whoever grills the fish today makes the bread next week. So everybody understands what the others need.', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:media-text -->

<!-- wp:quote {"className":"is-style-statement"} -->
<blockquote class="wp-block-quote is-style-statement"><!-- wp:paragraph -->
<p><?php esc_html_e( 'You cannot turn a fire down. You can only move the pan.', 'kerbit' ); ?></p>
<!-- /wp:paragraph --><cite><?php esc_html_e( 'Lukas, head of the kitchen', 'kerbit' ); ?></cite></blockquote>
<!-- /wp:quote -->

<!-- wp:gallery {"linkTo":"none","sizeSlug":"full"} -->
<figure class="wp-block-gallery has-nested-images columns-default is-cropped"><!-- wp:image {"lightbox":{"enabled":true},"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/octopus.webp' ) ); ?>" alt="<?php esc_attr_e( 'Grilled octopus on a plate', 'kerbit' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:image {"lightbox":{"enabled":true},"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/steak.webp' ) ); ?>" alt="<?php esc_attr_e( 'Sliced steak from the grill', 'kerbit' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:image {"lightbox":{"enabled":true},"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/lemon.webp' ) ); ?>" alt="<?php esc_attr_e( 'Grilled lemon halves', 'kerbit' ); ?>"/></figure>
<!-- /wp:image --></figure>
<!-- /wp:gallery -->

<!-- wp:heading -->
<h2 class="wp-block-heading" id="which-wood-for-which-dish"><?php esc_html_e( 'Which wood for which dish', 'kerbit' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'The wood changes the taste more than most people think.', 'kerbit' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:table {"hasFixedLayout":false} -->
<figure class="wp-block-table"><table><thead><tr><th><?php esc_html_e( 'Wood', 'kerbit' ); ?></th><th><?php esc_html_e( 'Good for', 'kerbit' ); ?></th><th><?php esc_html_e( 'Burns for', 'kerbit' ); ?></th></tr></thead><tbody><tr><td><?php esc_html_e( 'Beech', 'kerbit' ); ?></td><td><?php esc_html_e( 'Fish and vegetables', 'kerbit' ); ?></td><td><?php esc_html_e( '1 hour', 'kerbit' ); ?></td></tr><tr><td><?php esc_html_e( 'Oak', 'kerbit' ); ?></td><td><?php esc_html_e( 'Beef and lamb', 'kerbit' ); ?></td><td><?php esc_html_e( '3 hours', 'kerbit' ); ?></td></tr><tr><td><?php esc_html_e( 'Cherry', 'kerbit' ); ?></td><td><?php esc_html_e( 'Duck and pork', 'kerbit' ); ?></td><td><?php esc_html_e( '2 hours', 'kerbit' ); ?></td></tr><tr><td><?php esc_html_e( 'Vine cuttings', 'kerbit' ); ?></td><td><?php esc_html_e( 'Oysters', 'kerbit' ); ?></td><td><?php esc_html_e( '10 minutes', 'kerbit' ); ?></td></tr></tbody></table></figure>
<!-- /wp:table -->

<!-- wp:heading -->
<h2 class="wp-block-heading" id="grilled-leeks-for-your-garden"><?php esc_html_e( 'Grilled leeks for your garden', 'kerbit' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'You need four leeks, olive oil, salt and one lemon.', 'kerbit' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"ordered":true} -->
<ol class="wp-block-list"><!-- wp:list-item -->
<li><?php esc_html_e( 'Let the wood burn down until you see grey embers.', 'kerbit' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Lay the whole leeks into the embers for 15 minutes.', 'kerbit' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Peel off the black layers.', 'kerbit' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Cut the soft inside open and add oil, salt and lemon.', 'kerbit' ); ?></li>
<!-- /wp:list-item --></ol>
<!-- /wp:list -->

<!-- wp:heading -->
<h2 class="wp-block-heading" id="questions-from-our-guests"><?php esc_html_e( 'Questions from our guests', 'kerbit' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:accordion -->
<div role="group" class="wp-block-accordion"><!-- wp:accordion-item -->
<div class="wp-block-accordion-item"><!-- wp:accordion-heading -->
<h3 class="wp-block-accordion-heading"><button type="button" class="wp-block-accordion-heading__toggle"><span class="wp-block-accordion-heading__toggle-title"><?php esc_html_e( 'Will my clothes smell of smoke?', 'kerbit' ); ?></span><span class="wp-block-accordion-heading__toggle-icon" aria-hidden="true">+</span></button></h3>
<!-- /wp:accordion-heading -->

<!-- wp:accordion-panel -->
<div role="region" class="wp-block-accordion-panel"><!-- wp:paragraph -->
<p><?php esc_html_e( 'No. The hood above the fire is strong, and the tables stand far enough away.', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:accordion-panel --></div>
<!-- /wp:accordion-item -->

<!-- wp:accordion-item -->
<div class="wp-block-accordion-item"><!-- wp:accordion-heading -->
<h3 class="wp-block-accordion-heading"><button type="button" class="wp-block-accordion-heading__toggle"><span class="wp-block-accordion-heading__toggle-title"><?php esc_html_e( 'Is there something without meat?', 'kerbit' ); ?></span><span class="wp-block-accordion-heading__toggle-icon" aria-hidden="true">+</span></button></h3>
<!-- /wp:accordion-heading -->

<!-- wp:accordion-panel -->
<div role="region" class="wp-block-accordion-panel"><!-- wp:paragraph -->
<p><?php esc_html_e( 'Every evening there are at least four dishes without meat, two of them without milk and eggs.', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:accordion-panel --></div>
<!-- /wp:accordion-item -->

<!-- wp:accordion-item -->
<div class="wp-block-accordion-item"><!-- wp:accordion-heading -->
<h3 class="wp-block-accordion-heading"><button type="button" class="wp-block-accordion-heading__toggle"><span class="wp-block-accordion-heading__toggle-title"><?php esc_html_e( 'May I watch the kitchen?', 'kerbit' ); ?></span><span class="wp-block-accordion-heading__toggle-icon" aria-hidden="true">+</span></button></h3>
<!-- /wp:accordion-heading -->

<!-- wp:accordion-panel -->
<div role="region" class="wp-block-accordion-panel"><!-- wp:paragraph -->
<p><?php esc_html_e( 'The four seats at the counter are the best place for that. Tell us when you reserve.', 'kerbit' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:accordion-panel --></div>
<!-- /wp:accordion-item --></div>
<!-- /wp:accordion -->

<!-- wp:group {"className":"kerbit-call is-style-section-panel","style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group kerbit-call is-style-section-panel"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Come and see the fire', 'kerbit' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'The seats at the counter are free from Wednesday to Sunday.', 'kerbit' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Call us', 'kerbit' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
