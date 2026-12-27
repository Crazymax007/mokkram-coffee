<?php
/**
 * Title: ปุ่มสอบถามรายการนี้
 * Slug: mokkram/product-inquire
 * Inserter: no
 */
?>
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( mokkram_page_url( 'contact' ) ); ?>"><?php esc_html_e( 'สอบถามรายการนี้', 'mokkram' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( mokkram_products_url() ); ?>"><?php esc_html_e( 'ดูรายการทั้งหมด', 'mokkram' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
