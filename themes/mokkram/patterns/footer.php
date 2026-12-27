<?php
/**
 * Title: ท้ายเว็บ
 * Slug: mokkram/footer
 * Inserter: no
 */
?>
<!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images' ) ); ?>/ridge.jpg","dimRatio":0,"anchor":"contact","className":"end"} -->
<div class="wp-block-cover end" id="contact"><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/images' ) ); ?>/ridge.jpg" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"end-columns"} -->
<div class="wp-block-group end-columns"><!-- wp:group -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"name"} -->
<p class="name"><?php esc_html_e( 'หมอกคราม', 'mokkram' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'แวะมาคุย มาชิม หรือมาเดินดูไร่กันก่อนก็ได้', 'mokkram' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"metadata":{"bindings":{"url":{"source":"mokkram/contact","args":{"key":"line"}}}}} -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="https://line.me/"><?php esc_html_e( 'ทักทาง LINE', 'mokkram' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group -->
<div class="wp-block-group"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'ติดต่อ', 'mokkram' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:list {"className":"contact-list"} -->
<ul class="wp-block-list contact-list"><!-- wp:list-item {"metadata":{"bindings":{"content":{"source":"mokkram/contact","args":{"key":"phone"}}}}} -->
<li><a href="tel:053000000"><?php esc_html_e( 'โทร 053-000-000', 'mokkram' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item {"metadata":{"bindings":{"content":{"source":"mokkram/contact","args":{"key":"facebook"}}}}} -->
<li><a href="https://www.facebook.com/">Facebook</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item {"metadata":{"bindings":{"content":{"source":"mokkram/contact","args":{"key":"email"}}}}} -->
<li><a href="mailto:hello@example.com">hello@example.com</a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->

<!-- wp:group -->
<div class="wp-block-group"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'ข่าวจากไร่', 'mokkram' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:latest-posts {"postsToShow":2,"displayPostDate":true} /-->

<!-- wp:paragraph {"className":"end-more"} -->
<p class="end-more"><a href="<?php echo esc_url( mokkram_page_url( 'news' ) ); ?>"><?php esc_html_e( 'ดูข่าวทั้งหมด', 'mokkram' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"end-fine"} -->
<div class="wp-block-group end-fine"><!-- wp:paragraph -->
<p><?php esc_html_e( 'เว็บไซต์ตัวอย่าง ไม่ใช่ธุรกิจจริง', 'mokkram' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="<?php echo esc_url( mokkram_page_url( 'privacy' ) ); ?>"><?php esc_html_e( 'นโยบายความเป็นส่วนตัว', 'mokkram' ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'ที่มาของภาพถ่าย', 'mokkram' ); ?></summary><!-- wp:paragraph -->
<p><a href="https://commons.wikimedia.org/wiki/File:Phu_Chi_Fa_(%E0%B8%A0%E0%B8%B9%E0%B8%8A%E0%B8%B5%E0%B9%89%E0%B8%9F%E0%B9%89%E0%B8%B2).jpg">WizardofWisdom</a> <a href="https://creativecommons.org/licenses/by-sa/4.0/">CC BY-SA 4.0</a><br><a href="https://commons.wikimedia.org/wiki/File:Coffee_Harvest_Laos.jpg">Thomas Schoch</a> <a href="https://creativecommons.org/licenses/by-sa/3.0/">CC BY-SA 3.0</a><br><a href="https://commons.wikimedia.org/wiki/File:Coffee_Cupping-1.jpg">Visitor7</a> <a href="https://creativecommons.org/licenses/by-sa/3.0/">CC BY-SA 3.0</a><br><a href="https://commons.wikimedia.org/wiki/File:Coffea_arabica_003.JPG">H. Zell (1)</a> <a href="https://creativecommons.org/licenses/by-sa/3.0/">CC BY-SA 3.0</a><br><a href="https://commons.wikimedia.org/wiki/File:Coffea_arabica_006.JPG">H. Zell (2)</a> <a href="https://creativecommons.org/licenses/by-sa/3.0/">CC BY-SA 3.0</a><br><a href="https://commons.wikimedia.org/wiki/File:Maejantai_Chiang_Rai_province_04.JPG">Takeaway</a> <a href="https://creativecommons.org/licenses/by-sa/3.0/">CC BY-SA 3.0</a><br><a href="https://commons.wikimedia.org/wiki/File:Coffee_Bean_Drying_Table_-_Tanzania.jpg">Harald Ulver</a> <a href="https://creativecommons.org/licenses/by-sa/4.0/">CC BY-SA 4.0</a><br><a href="https://commons.wikimedia.org/wiki/File:Beans_Dropping_from_a_Coffee_Roaster.JPG">Jkafader</a> <a href="https://creativecommons.org/licenses/by-sa/3.0/">CC BY-SA 3.0</a></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->
