<?php
/**
 * Title: หน้าเกี่ยวกับเรา
 * Slug: mokkram/page-about
 * Categories: featured
 * Block Types: core/post-content
 * Post Types: page
 */
?>
<!-- wp:group {"tagName":"section","className":"intro","metadata":{"name":"เปิดหน้า"}} -->
<section class="wp-block-group intro"><!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php esc_html_e( '24 ครอบครัว บนดอยเดียวกัน', 'mokkram' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'หมอกครามเริ่มจากเพื่อนบ้านที่ปลูกกาแฟอยู่คนละแปลง แล้วตกลงกันว่าจะเก็บ ตาก และคั่วด้วยกัน', 'mokkram' ); ?></p>
<!-- /wp:paragraph --></section>
<!-- /wp:group -->

<!-- wp:image {"className":"wide-photo"} -->
<figure class="wp-block-image wide-photo"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images' ) ); ?>/pickers.jpg" alt="<?php esc_attr_e( 'คนเก็บกาแฟสองคนกำลังเก็บผลจากต้น', 'mokkram' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:group {"tagName":"section","className":"history","metadata":{"name":"ประวัติ"}} -->
<section class="wp-block-group history"><!-- wp:group -->
<div class="wp-block-group"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'เรื่องของไร่', 'mokkram' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php esc_html_e( 'ข้อมูลตัวอย่างสำหรับเว็บสาธิต', 'mokkram' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:list {"className":"years"} -->
<ul class="wp-block-list years"><!-- wp:list-item -->
<li><strong><?php esc_html_e( '2551', 'mokkram' ); ?></strong><?php esc_html_e( 'เจ็ดครอบครัวแรกปลูกกาแฟแซมใต้ร่มไม้เดิม แทนการเปิดพื้นที่ใหม่', 'mokkram' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong><?php esc_html_e( '2557', 'mokkram' ); ?></strong><?php esc_html_e( 'สร้างลานตากแบบแคร่ยกพื้นร่วมกัน จากเดิมที่ต่างคนต่างตากหน้าบ้าน', 'mokkram' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong><?php esc_html_e( '2562', 'mokkram' ); ?></strong><?php esc_html_e( 'ซื้อเครื่องคั่วเครื่องแรก และเริ่มขายกาแฟคั่วในชื่อหมอกคราม', 'mokkram' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong><?php esc_html_e( '2566', 'mokkram' ); ?></strong><?php esc_html_e( 'เปิดให้คนนอกขึ้นมาเดินชมไร่และลองคั่วเอง', 'mokkram' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","className":"belief","metadata":{"name":"วิสัยทัศน์และพันธกิจ"}} -->
<section class="wp-block-group belief"><!-- wp:group -->
<div class="wp-block-group"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'วิสัยทัศน์', 'mokkram' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"vision"} -->
<p class="vision"><?php esc_html_e( 'อยู่กับป่าได้ และอยู่ได้ด้วยกาแฟ', 'mokkram' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group -->
<div class="wp-block-group"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'พันธกิจ', 'mokkram' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:list {"className":"mission"} -->
<ul class="wp-block-list mission"><!-- wp:list-item -->
<li><?php esc_html_e( 'ปลูกใต้ร่มไม้เดิม ไม่เปิดป่าเพิ่ม', 'mokkram' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'รับซื้อจากทุกครอบครัวในราคาที่ตกลงกันก่อนเก็บเกี่ยว', 'mokkram' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'บอกที่มาของกาแฟทุกถุงด้วยเลขชุด', 'mokkram' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'สอนคนรุ่นถัดไปทั้งเรื่องปลูก คั่ว และชิม', 'mokkram' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","className":"people","metadata":{"name":"คนในไร่"}} -->
<section class="wp-block-group people"><!-- wp:group {"className":"people-text"} -->
<div class="wp-block-group people-text"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'ใครทำอะไรในไร่', 'mokkram' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:list {"className":"roles"} -->
<ul class="wp-block-list roles"><!-- wp:list-item -->
<li><strong><?php esc_html_e( 'คนปลูก', 'mokkram' ); ?></strong><?php esc_html_e( 'ดูแลแปลงของครอบครัวตัวเอง และช่วยแปลงข้างๆ ช่วงเก็บเกี่ยว', 'mokkram' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong><?php esc_html_e( 'คนตาก', 'mokkram' ); ?></strong><?php esc_html_e( 'เกลี่ยเมล็ดบนแคร่ และเก็บเข้าร่มก่อนฝนมา', 'mokkram' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong><?php esc_html_e( 'คนคั่ว', 'mokkram' ); ?></strong><?php esc_html_e( 'คั่วทีละชุดเล็ก ชิม แล้วจดผลไว้ทุกครั้ง', 'mokkram' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong><?php esc_html_e( 'คนพาชมไร่', 'mokkram' ); ?></strong><?php esc_html_e( 'ลูกหลานในหมู่บ้านที่โตมากับแปลงกาแฟ', 'mokkram' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( mokkram_page_url( 'contact' ) ); ?>"><?php esc_html_e( 'มาเยี่ยมไร่', 'mokkram' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( mokkram_products_url() ); ?>"><?php esc_html_e( 'ดูกาแฟและบริการ', 'mokkram' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:image -->
<figure class="wp-block-image"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images' ) ); ?>/nursery.jpg" alt="<?php esc_attr_e( 'ชายคนหนึ่งดูแลต้นกล้ากาแฟในแปลง', 'mokkram' ); ?>"/></figure>
<!-- /wp:image --></section>
<!-- /wp:group -->
