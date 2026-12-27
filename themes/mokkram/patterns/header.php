<?php
/**
 * Title: ส่วนหัว
 * Slug: mokkram/header
 * Inserter: no
 */
?>
<!-- wp:group {"className":"site-head"} -->
<div class="wp-block-group site-head"><!-- wp:site-title {"level":0} /-->

<!-- wp:navigation {"overlayBackgroundColor":"deep","overlayTextColor":"mist","ariaLabel":"<?php esc_html_e( 'เมนูหลัก', 'mokkram' ); ?>"} -->
<!-- wp:navigation-link {"label":"<?php esc_html_e( 'เกี่ยวกับเรา', 'mokkram' ); ?>","url":"<?php echo esc_url( mokkram_page_url( 'about' ) ); ?>","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"<?php esc_html_e( 'กาแฟและบริการ', 'mokkram' ); ?>","url":"<?php echo esc_url( mokkram_products_url() ); ?>","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"<?php esc_html_e( 'การผลิต', 'mokkram' ); ?>","url":"<?php echo esc_url( mokkram_page_url( 'process' ) ); ?>","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"<?php esc_html_e( 'ข่าวสาร', 'mokkram' ); ?>","url":"<?php echo esc_url( mokkram_page_url( 'news' ) ); ?>","kind":"custom"} /-->

<?php echo mokkram_language_links(); // phpcs:ignore -- ทำความสะอาดไว้ในฟังก์ชันแล้ว ?>

<!-- wp:navigation-link {"label":"<?php esc_html_e( 'ติดต่อ', 'mokkram' ); ?>","url":"<?php echo esc_url( mokkram_page_url( 'contact' ) ); ?>","kind":"custom","className":"is-contact"} /-->
<!-- /wp:navigation --></div>
<!-- /wp:group -->
