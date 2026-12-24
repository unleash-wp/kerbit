<?php
/**
 * Title: Blog with sidebar
 * Slug: kerbit/template-blog-sidebar
 * Template Types: home, index
 * Inserter: no
 * Viewport width: 1440
 *
 * @package Kerbit
 */

?>
<!-- wp:template-part {"slug":"header","tagName":"header"} /-->

<!-- wp:group {"tagName":"main","align":"full","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<main class="wp-block-group alignfull"><!-- wp:pattern {"slug":"kerbit/hidden-journal-opening"} /-->

<!-- wp:group {"align":"full","className":"kerbit-section","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull kerbit-section"><!-- wp:columns {"align":"wide","className":"kerbit-with-sidebar","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns alignwide kerbit-with-sidebar"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:query {"query":{"perPage":9,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true}} -->
<div class="wp-block-query"><!-- wp:post-template {"className":"is-style-masonry","layout":{"type":"default"}} -->
<!-- wp:post-featured-image /-->

<!-- wp:group {"className":"kerbit-card","style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group kerbit-card"><!-- wp:post-terms {"term":"category","className":"kerbit-card__topic"} /-->

<!-- wp:post-title {"level":2,"isLink":true} /-->

<!-- wp:post-date {"isLink":true} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-pagination {"paginationArrow":"chevron","layout":{"type":"flex","justifyContent":"space-between"}} -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-numbers /-->

<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->

<!-- wp:query-no-results -->
<!-- wp:pattern {"slug":"kerbit/hidden-no-results"} /-->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"20rem"} -->
<div class="wp-block-column" style="flex-basis:20rem"><!-- wp:template-part {"slug":"sidebar"} /--></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group --></main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->
