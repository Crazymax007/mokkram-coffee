<?php
/**
 * Title: รายการผลผลิตและบริการ
 * Slug: mokkram/product-list
 * Inserter: no
 */
?>
<!-- wp:query-title {"type":"archive","showPrefix":false} /-->

<!-- wp:group {"className":"catalog-filter"} -->
<div class="wp-block-group catalog-filter"><!-- wp:paragraph {"className":"catalog-all"} -->
<p class="catalog-all"><a href="<?php echo esc_url( mokkram_products_url() ); ?>"><?php esc_html_e( 'ทั้งหมด', 'mokkram' ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:categories {"taxonomy":"mokkram_product_type"} /--></div>
<!-- /wp:group -->

<!-- wp:query {"query":{"inherit":true},"className":"catalog-list"} -->
<div class="wp-block-query catalog-list"><!-- wp:post-template -->
<!-- wp:post-featured-image /-->

<!-- wp:post-terms {"term":"mokkram_product_type"} /-->

<!-- wp:post-title {"isLink":true} /-->

<!-- wp:post-excerpt {"excerptLength":100} /-->
<!-- /wp:post-template -->

<!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-numbers /-->

<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'ยังไม่มีรายการในหมวดนี้', 'mokkram' ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query -->
