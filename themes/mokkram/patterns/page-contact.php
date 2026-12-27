<?php
/**
 * Title: หน้าติดต่อเรา
 * Slug: mokkram/page-contact
 * Categories: featured
 * Block Types: core/post-content
 * Post Types: page
 */
?>
<!-- wp:group {"tagName":"section","className":"contact","metadata":{"name":"ติดต่อ"}} -->
<section class="wp-block-group contact"><!-- wp:group {"className":"contact-text"} -->
<div class="wp-block-group contact-text"><!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php esc_html_e( 'แวะมาคุยกันก่อนได้', 'mokkram' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'อยากซื้อกาแฟ ขอตัวอย่างสารกาแฟ หรือขึ้นมาเดินชมไร่ ทักมาทางไหนก็ได้ที่สะดวก', 'mokkram' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"metadata":{"bindings":{"url":{"source":"mokkram/contact","args":{"key":"line"}}}}} -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="https://line.me/"><?php esc_html_e( 'ทักทาง LINE', 'mokkram' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:list {"className":"channels"} -->
<ul class="wp-block-list channels"><!-- wp:list-item {"metadata":{"bindings":{"content":{"source":"mokkram/contact","args":{"key":"phone"}}}}} -->
<li><strong><?php esc_html_e( 'โทร', 'mokkram' ); ?></strong><a href="tel:053000000">053-000-000</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item {"metadata":{"bindings":{"content":{"source":"mokkram/contact","args":{"key":"email"}}}}} -->
<li><strong><?php esc_html_e( 'อีเมล', 'mokkram' ); ?></strong><a href="mailto:hello@example.com">hello@example.com</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item {"metadata":{"bindings":{"content":{"source":"mokkram/contact","args":{"key":"facebook"}}}}} -->
<li><strong>Facebook</strong><a href="https://www.facebook.com/"><?php esc_html_e( 'หมอกคราม', 'mokkram' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong><?php esc_html_e( 'ที่อยู่', 'mokkram' ); ?></strong><?php esc_html_e( 'อ.แม่สรวย จ.เชียงราย', 'mokkram' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong><?php esc_html_e( 'เปิดให้เข้าชม', 'mokkram' ); ?></strong><?php esc_html_e( 'ทุกวัน 9:00 ถึง 16:00 น. นัดล่วงหน้า', 'mokkram' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php esc_html_e( 'ช่องทางและที่อยู่เป็นข้อมูลตัวอย่าง แผนที่แสดงแค่ระดับอำเภอ', 'mokkram' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"contact-form"} -->
<div class="wp-block-group contact-form"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'ฝากข้อความไว้', 'mokkram' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:shortcode -->
[contact-form-7 title="<?php esc_attr_e( 'ฟอร์มติดต่อ', 'mokkram' ); ?>"]
<!-- /wp:shortcode -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php esc_html_e( 'เว็บตัวอย่าง ไม่ต้องใส่ข้อมูลจริง', 'mokkram' ); ?> <a href="<?php echo esc_url( mokkram_page_url( 'privacy' ) ); ?>"><?php esc_html_e( 'อ่านนโยบายความเป็นส่วนตัว', 'mokkram' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:html -->
<iframe class="map" title="<?php esc_attr_e( 'แผนที่อำเภอแม่สรวย จังหวัดเชียงราย', 'mokkram' ); ?>" src="https://www.google.com/maps?q=%E0%B8%AD%E0%B8%B3%E0%B9%80%E0%B8%A0%E0%B8%AD%E0%B9%81%E0%B8%A1%E0%B9%88%E0%B8%AA%E0%B8%A3%E0%B8%A7%E0%B8%A2+%E0%B9%80%E0%B8%8A%E0%B8%B5%E0%B8%A2%E0%B8%87%E0%B8%A3%E0%B8%B2%E0%B8%A2&amp;z=11&amp;hl=<?php echo esc_attr( substr( determine_locale(), 0, 2 ) ); ?>&amp;output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
<!-- /wp:html --></section>
<!-- /wp:group -->
