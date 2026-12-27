<?php
/**
 * Plugin Name: Mok Kram Catalog
 * Description: เพิ่มเมนู "ผลผลิตและบริการ" ในหลังบ้าน พร้อมหมวดหมู่ และเตรียมฟอร์มติดต่อให้ Contact Form 7 ข้อมูลยังอยู่แม้เปลี่ยนธีม
 * Version: 0.1.0
 * Requires at least: 7.2
 * Requires PHP: 8.4
 * Text Domain: mokkram-catalog
 */

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/contact-form.php';
require_once __DIR__ . '/seo.php';
require_once __DIR__ . '/contact-channels.php';

const MOKKRAM_PRODUCT      = 'mokkram_product';
const MOKKRAM_PRODUCT_TYPE = 'mokkram_product_type';

function mokkram_catalog_register(): void {
	load_plugin_textdomain( 'mokkram-catalog', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );

	register_post_type(
		MOKKRAM_PRODUCT,
		array(
			'labels'        => array(
				'name'                  => __( 'ผลผลิตและบริการ', 'mokkram-catalog' ), // ใช้เป็นหัวข้อหน้ารวมด้วย จึงต้องแปลได้
				'singular_name'         => 'ผลผลิตหรือบริการ',
				'add_new'               => 'เพิ่มรายการ',
				'add_new_item'          => 'เพิ่มผลผลิตหรือบริการ',
				'edit_item'             => 'แก้ไขรายการ',
				'new_item'              => 'รายการใหม่',
				'view_item'             => 'ดูรายการ',
				'view_items'            => 'ดูผลผลิตและบริการ',
				'search_items'          => 'ค้นหารายการ',
				'not_found'             => 'ยังไม่มีรายการ',
				'not_found_in_trash'    => 'ไม่มีรายการในถังขยะ',
				'all_items'             => 'รายการทั้งหมด',
				'featured_image'        => 'รูปหลัก',
				'set_featured_image'    => 'เลือกรูปหลัก',
				'remove_featured_image' => 'เอารูปหลักออก',
				'use_featured_image'    => 'ใช้เป็นรูปหลัก',
			),
			'public'        => true,
			'has_archive'   => true,
			'rewrite'       => array( 'slug' => 'products' ),
			'menu_icon'     => 'dashicons-coffee',
			'menu_position' => 5,
			'show_in_rest'  => true, // ใช้หน้าแก้ไขแบบบล็อก
			'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
		)
	);

	register_taxonomy(
		MOKKRAM_PRODUCT_TYPE,
		MOKKRAM_PRODUCT,
		array(
			'labels'            => array(
				'name'          => 'หมวดหมู่',
				'singular_name' => 'หมวดหมู่',
				'all_items'     => 'หมวดหมู่ทั้งหมด',
				'edit_item'     => 'แก้ไขหมวดหมู่',
				'add_new_item'  => 'เพิ่มหมวดหมู่',
				'new_item_name' => 'ชื่อหมวดหมู่ใหม่',
				'search_items'  => 'ค้นหาหมวดหมู่',
				'not_found'     => 'ยังไม่มีหมวดหมู่',
			),
			'hierarchical'      => true, // เลือกจากช่องติ๊ก ไม่ต้องพิมพ์เอง
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array( 'slug' => 'product-type' ),
		)
	);
}
add_action( 'init', 'mokkram_catalog_register' );

// ให้ Polylang แปลรายการและหมวดหมู่ได้ โดยไม่ต้องไปติ๊กในหน้าตั้งค่า
add_filter( 'pll_get_post_types', fn( array $types ) => $types + array( MOKKRAM_PRODUCT => MOKKRAM_PRODUCT ) );
add_filter( 'pll_get_taxonomies', fn( array $taxonomies ) => $taxonomies + array( MOKKRAM_PRODUCT_TYPE => MOKKRAM_PRODUCT_TYPE ) );

// เปิดปลั๊กอินครั้งแรก: ใส่หมวดหมู่ตั้งต้น และให้ WordPress รู้จักลิงก์ใหม่
function mokkram_catalog_activate(): void {
	mokkram_catalog_register();

	if ( ! get_terms( array( 'taxonomy' => MOKKRAM_PRODUCT_TYPE, 'hide_empty' => false, 'fields' => 'ids' ) ) ) {
		$types = array(
			'roasted'  => array( 'เมล็ดคั่ว', 'เมล็ดกาแฟอาราบิก้าคั่วอ่อน กลาง และเข้ม จากแปลงของไร่บนดอยเชียงราย คั่วเป็นชุดเล็ก' ),
			'green'    => array( 'สารกาแฟ', 'สารกาแฟอาราบิก้าจากเชียงรายสำหรับโรงคั่วและคู่ค้า มีทั้งแบบล้างและแบบตากทั้งผล' ),
			'tour'     => array( 'ทัวร์ไร่', 'เดินชมแปลงกาแฟ ลานตาก และโรงคั่วบนดอยเชียงราย พร้อมคนที่ทำงานอยู่ที่ไร่' ),
			'workshop' => array( 'เวิร์กช็อป', 'เวิร์กช็อปคั่วและชิมกาแฟที่ไร่บนดอยเชียงราย ไม่ต้องมีพื้นฐาน' ),
		);
		foreach ( $types as $slug => list( $name, $description ) ) {
			wp_insert_term( $name, MOKKRAM_PRODUCT_TYPE, array( 'slug' => $slug, 'description' => $description ) );
		}
	}
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'mokkram_catalog_activate' );
register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );
