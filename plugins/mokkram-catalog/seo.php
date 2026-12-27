<?php
/**
 * ค่าเริ่มต้นของ Yoast SEO: รายการและข่าวใหม่มีคำอธิบายบน Google เองจากคำโปรย
 * ตั้งให้ครั้งเดียว หลังจากนั้นแก้ได้ที่เมนู Yoast SEO ในหลังบ้าน
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'admin_init',
	function () {
		if ( ! class_exists( 'WPSEO_Options' ) || get_option( 'mokkram_seo_defaults' ) ) {
			return;
		}
		update_option( 'mokkram_seo_defaults', 1 );
		$defaults = array(
			'metadesc-post'                        => '%%excerpt%%',
			'metadesc-page'                        => '%%excerpt%%',
			'metadesc-' . MOKKRAM_PRODUCT          => '%%excerpt%%',
			'metadesc-tax-' . MOKKRAM_PRODUCT_TYPE => '%%category_description%%',
			'title-ptarchive-' . MOKKRAM_PRODUCT   => '%%pt_plural%% %%page%% %%sep%% %%sitename%%',
			'title-tax-' . MOKKRAM_PRODUCT_TYPE    => '%%term_title%% %%page%% %%sep%% %%sitename%%',
			// หน้าที่เนื้อหาซ้ำกับหน้าข่าว ไม่ต้องให้ Google เก็บ
			'disable-author'                       => true,
			'disable-date'                         => true,
			'noindex-tax-category'                 => true,
		);
		foreach ( $defaults as $key => $value ) {
			WPSEO_Options::set( $key, $value );
		}
	}
);

// หน้ารวมไม่มีหน้าแก้ไขของตัวเอง ถ้ายังไม่ได้กรอกคำอธิบายใน Yoast ให้ใช้ข้อความนี้
function mokkram_archive_description( $description ) {
	if ( $description || ! is_post_type_archive( MOKKRAM_PRODUCT ) ) {
		return $description;
	}
	return __( 'เมล็ดกาแฟคั่ว สารกาแฟสำหรับโรงคั่ว ทัวร์ไร่ และเวิร์กช็อปคั่วกาแฟ จากไร่อาราบิก้าบนดอยเชียงราย', 'mokkram-catalog' );
}
add_filter( 'wpseo_metadesc', 'mokkram_archive_description' );
add_filter( 'wpseo_opengraph_desc', 'mokkram_archive_description' );
