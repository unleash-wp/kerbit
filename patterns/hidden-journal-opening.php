<?php
/**
 * Title: Opening of the blog
 * Slug: kerbit/hidden-journal-opening
 * Inserter: no
 *
 * @package Kerbit
 */

?>
<!-- wp:group {"align":"full","className":"kerbit-opening","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull kerbit-opening"><!-- wp:heading {"level":1,"align":"wide"} -->
<h1 class="wp-block-heading alignwide"><?php esc_html_e( 'Journal', 'kerbit' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:terms-query {"termQuery":{"perPage":6,"taxonomy":"category","order":"desc","orderBy":"count","include":[],"hideEmpty":true,"showNested":false,"inherit":false},"align":"wide","className":"kerbit-topics kerbit-topics--row"} -->
<div class="wp-block-terms-query alignwide kerbit-topics kerbit-topics--row"><!-- wp:term-template -->
<!-- wp:term-name {"isLink":true} /-->
<!-- /wp:term-template --></div>
<!-- /wp:terms-query --></div>
<!-- /wp:group -->
