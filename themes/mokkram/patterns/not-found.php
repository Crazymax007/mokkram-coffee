<?php
/**
 * Title: ไม่พบหน้านี้
 * Slug: mokkram/not-found
 * Inserter: no
 */
?>
<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php esc_html_e( 'ไม่พบหน้านี้', 'mokkram' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'หน้านี้อาจถูกย้ายหรือลบไปแล้ว ลองเริ่มจากหน้าแรก หรือดูกาแฟและบริการของเรา', 'mokkram' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'กลับหน้าแรก', 'mokkram' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( mokkram_products_url() ); ?>"><?php esc_html_e( 'ดูกาแฟและบริการ', 'mokkram' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
