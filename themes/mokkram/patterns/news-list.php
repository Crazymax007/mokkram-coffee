<?php
/**
 * Title: รายการข่าว
 * Slug: mokkram/news-list
 * Inserter: no
 */
?>
<!-- wp:query {"query":{"inherit":true},"className":"news-list"} -->
<div class="wp-block-query news-list"><!-- wp:post-template -->
<!-- wp:post-date /-->

<!-- wp:group {"className":"news-text"} -->
<div class="wp-block-group news-text"><!-- wp:post-title {"isLink":true} /-->

<!-- wp:post-excerpt {"excerptLength":100} /--></div>
<!-- /wp:group -->

<!-- wp:post-featured-image /-->
<!-- /wp:post-template -->

<!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-numbers /-->

<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'ยังไม่มีข่าว', 'mokkram' ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query -->
