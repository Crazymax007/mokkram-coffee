<?php
/**
 * ตั้งค่าธีม: โหลดสไตล์ โหลดฉาก 3 มิติเฉพาะหน้าแรก และสร้างหน้าแรกให้ครั้งแรกที่เปิดใช้ธีม
 */

defined( 'ABSPATH' ) || exit;

// ใช้เวลาที่แก้ไฟล์เป็นเลขรุ่น เบราว์เซอร์จะได้ไม่ใช้ไฟล์เก่าที่จำไว้
function mokkram_version( string $file ): string {
	return (string) filemtime( get_theme_file_path( $file ) );
}

// ลิงก์หน้ารวมผลผลิตและบริการ ถ้าปิดปลั๊กอินอยู่ให้ไปส่วนกาแฟในหน้าแรกแทน
function mokkram_products_url(): string {
	return get_post_type_archive_link( 'mokkram_product' ) ?: home_url( '/#coffee' );
}

add_action(
	'after_setup_theme',
	function () {
		load_theme_textdomain( 'mokkram', get_theme_file_path( 'languages' ) );
		add_editor_style( array( 'style.css', 'assets/css/home.css' ) );
	}
);

add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_style( 'mokkram', get_theme_file_uri( 'style.css' ), array(), mokkram_version( 'style.css' ) );

		if ( ! is_front_page() ) {
			return;
		}

		wp_enqueue_style( 'mokkram-home', get_theme_file_uri( 'assets/css/home.css' ), array( 'mokkram' ), mokkram_version( 'assets/css/home.css' ) );

		$modules = array(
			'three'                  => array( 'vendor/three.module.min.js', array() ),
			'three/room-environment' => array( 'vendor/RoomEnvironment.js', array( 'three' ) ),
			'@mokkram/math'          => array( 'math.js', array() ),
			'@mokkram/backdrop'      => array( 'backdrop.js', array( '@mokkram/math' ) ),
			'@mokkram/models'        => array( 'models.js', array( 'three', '@mokkram/math' ) ),
			'@mokkram/travel'        => array( 'travel.js', array( '@mokkram/math' ) ),
			'@mokkram/home'          => array( 'home.js', array( 'three', 'three/room-environment', '@mokkram/math', '@mokkram/backdrop', '@mokkram/models', '@mokkram/travel' ) ),
		);
		foreach ( $modules as $id => list( $file, $deps ) ) {
			wp_register_script_module( $id, get_theme_file_uri( "assets/js/$file" ), $deps, mokkram_version( "assets/js/$file" ) );
		}
		wp_enqueue_script_module( '@mokkram/home' );
	}
);

// จองความสูงของฉากตั้งแต่ต้น หน้าจะได้ไม่กระโดด ถ้าสคริปต์โหลดไม่สำเร็จให้กลับเป็นหน้าอ่านปกติ
add_action(
	'wp_head',
	function () {
		if ( is_front_page() ) {
			wp_print_inline_script_tag( "document.documentElement.classList.add('scene');addEventListener('load',()=>window.mokkramScene||document.documentElement.classList.remove('scene'));" );
		}
	},
	1
);

// ลิงก์ที่พาไปจุดอื่นในหน้าเดิมไม่ได้โหลดหน้าใหม่ จึงต้องสั่งปิดเมนูมือถือเอง
add_filter(
	'render_block_core/navigation-link',
	function ( string $html, array $block ): string {
		if ( ! str_contains( $block['attrs']['url'] ?? '', '#' ) ) {
			return $html;
		}
		$tags = new WP_HTML_Tag_Processor( $html );
		if ( $tags->next_tag( 'a' ) ) {
			$tags->set_attribute( 'data-wp-on--click', 'actions.closeMenuOnClick' );
		}
		return $tags->get_updated_html();
	},
	10,
	2
);

// รายการที่ยังไม่ใส่รูป ใช้ลายภูเขาแทนในหน้ารวม ส่วนหน้ารายละเอียดแสดงแค่ข้อความ
add_filter(
	'render_block_core/post-featured-image',
	function ( string $html ): string {
		if ( '' !== $html || 'mokkram_product' !== get_post_type() || is_singular() ) {
			return $html;
		}
		return '<figure class="wp-block-post-featured-image no-photo" aria-hidden="true"></figure>';
	}
);

// เปิดใช้ธีมครั้งแรกแล้วมีหน้าแรกให้แก้ทันที ถ้าตั้งหน้าแรกไว้แล้วจะไม่ไปยุ่ง
function mokkram_create_home_page(): void {
	if ( 'page' === get_option( 'show_on_front' ) ) {
		return;
	}

	$pattern = WP_Block_Patterns_Registry::get_instance()->get_registered( 'mokkram/home' );
	if ( ! $pattern ) {
		return;
	}

	$page_id = wp_insert_post(
		array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => 'หน้าแรก',
			'post_name'    => 'home',
			'post_content' => wp_slash( $pattern['content'] ),
		)
	);
	if ( $page_id ) {
		update_option( 'page_on_front', $page_id );
		update_option( 'show_on_front', 'page' );
	}
}
add_action( 'after_switch_theme', 'mokkram_create_home_page' );
