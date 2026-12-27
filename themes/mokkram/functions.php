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

// ลิงก์ไปหน้าตามชื่อในที่อยู่เว็บ ถ้าหน้านั้นถูกลบให้กลับหน้าแรก
// มีฉบับแปลในภาษาที่กำลังเปิดอยู่ก็ไปฉบับนั้น
function mokkram_page_url( string $slug ): string {
	$page = get_page_by_path( $slug );
	if ( $page && function_exists( 'pll_get_post' ) ) {
		$page = get_post( pll_get_post( $page->ID ) ?: $page->ID );
	}
	return $page && 'publish' === $page->post_status ? get_permalink( $page ) : home_url( '/' );
}

// ปุ่มสลับภาษา TH | EN ในเมนู พาไปหน้าเดียวกันในอีกภาษา ถ้าไม่ได้ใช้ Polylang จะไม่แสดง
function mokkram_language_links(): string {
	if ( ! function_exists( 'pll_the_languages' ) ) {
		return '';
	}
	$links = '';
	foreach ( pll_the_languages( array( 'raw' => 1 ) ) ?: array() as $language ) {
		$links .= get_comment_delimited_block_content(
			'navigation-link',
			array(
				'label'     => sprintf( '<span lang="%s">%s</span>', esc_attr( $language['locale'] ), esc_html( strtoupper( $language['slug'] ) ) ),
				'title'     => $language['name'],
				'url'       => esc_url( $language['url'] ),
				'kind'      => 'custom',
				'className' => $language['current_lang'] ? 'is-language is-current' : 'is-language',
			),
			''
		);
	}
	return $links;
}

add_action(
	'after_setup_theme',
	function () {
		load_theme_textdomain( 'mokkram', get_theme_file_path( 'languages' ) );
		add_editor_style( array( 'style.css', 'assets/css/home.css', 'assets/css/pages.css' ) );
	}
);

add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_style( 'mokkram', get_theme_file_uri( 'style.css' ), array(), mokkram_version( 'style.css' ) );
		if ( function_exists( 'pll_the_languages' ) ) {
			wp_enqueue_script( 'mokkram-language', get_theme_file_uri( 'assets/js/language.js' ), array(), mokkram_version( 'assets/js/language.js' ), false );
		}

		if ( ! is_front_page() ) {
			wp_enqueue_style( 'mokkram-pages', get_theme_file_uri( 'assets/css/pages.css' ), array( 'mokkram' ), mokkram_version( 'assets/css/pages.css' ) );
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

// ข้อความที่พิมพ์บนถุงกาแฟ 3 มิติ อยู่ที่นี่เพื่อให้แปลได้เหมือนข้อความอื่น
add_filter(
	'script_module_data_@mokkram/models',
	fn() => array(
		'name'   => array( __( 'หมอก', 'mokkram' ), __( 'คราม', 'mokkram' ) ),
		'weight' => __( '200 กรัม', 'mokkram' ),
		'farm'   => __( 'ไร่หมอกคราม', 'mokkram' ),
		'facts'  => array( __( 'อาราบิก้า จ.เชียงราย', 'mokkram' ), __( 'ความสูง 1,250 เมตร', 'mokkram' ), __( 'เก็บด้วยมือ ตากบนแคร่', 'mokkram' ), '', __( 'แปลง บ้านบน', 'mokkram' ), __( 'ชุดที่ 0127', 'mokkram' ) ),
	)
);

// ยังไม่ได้เปิด Contact Form 7 หน้าติดต่อจะซ่อนส่วนฟอร์ม ไม่โชว์โค้ดดิบ
add_filter(
	'render_block_core/group',
	fn( string $html, array $block ): string => 'contact-form' === ( $block['attrs']['className'] ?? '' ) && ! shortcode_exists( 'contact-form-7' ) ? '' : $html,
	10,
	2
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

// บอกโปรแกรมอ่านหน้าจอว่ากำลังใช้ภาษาไหนอยู่
add_filter(
	'render_block_core/navigation-link',
	function ( string $html, array $block ): string {
		$tags = new WP_HTML_Tag_Processor( $html );
		if ( 'is-language is-current' === ( $block['attrs']['className'] ?? '' ) && $tags->next_tag( 'a' ) ) {
			$tags->set_attribute( 'aria-current', 'true' );
		}
		return $tags->get_updated_html();
	},
	10,
	2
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

// ชื่อและคำอธิบายของหน้าหลักบน Google ใส่ให้ตอนสร้างหน้า แก้ทีหลังได้ในช่อง Yoast SEO ของแต่ละหน้า
// ชื่อที่เว้นว่างไว้จะใช้ชื่อหน้าตามปกติ
function mokkram_set_page_seo( int $id, string $slug ): void {
	$texts = array(
		'home'    => array( __( 'ไร่หมอกคราม กาแฟอาราบิก้าจากดอยเชียงราย', 'mokkram' ), __( 'กาแฟอาราบิก้าจากดอยในเชียงราย ที่ 24 ครอบครัวปลูก เก็บ และคั่วด้วยกัน ซื้อเมล็ดคั่วและสารกาแฟ หรือขึ้นมาเดินชมไร่', 'mokkram' ) ),
		'about'   => array( '', __( 'เพื่อนบ้าน 24 ครอบครัวบนดอยเดียวกัน ตกลงกันว่าจะเก็บ ตาก และคั่วกาแฟด้วยกัน อ่านประวัติ วิสัยทัศน์ และรู้จักคนที่ทำงานในไร่หมอกคราม', 'mokkram' ) ),
		'process' => array( __( 'ขั้นตอนการผลิตกาแฟ จากต้นถึงถุง', 'mokkram' ) . ' %%sep%% %%sitename%%', __( 'กาแฟหมอกครามปลูกใต้ร่มไม้ เก็บด้วยมือ ตากบนแคร่ และคั่วทีละชุดเล็ก ดูทุกขั้นตอนและวิธีดูแลดิน น้ำ และป่า', 'mokkram' ) ),
		'contact' => array( '', __( 'ติดต่อไร่หมอกคราม อ.แม่สรวย จ.เชียงราย เรื่องซื้อกาแฟ ขอตัวอย่างสารกาแฟ หรือนัดเข้าชมไร่ ทาง LINE โทรศัพท์ อีเมล หรือฟอร์ม', 'mokkram' ) ),
		'news'    => array( '', __( 'ข่าวจากไร่หมอกคราม ฤดูเก็บเกี่ยว กาแฟชุดใหม่ และรอบเปิดให้เข้าชมไร่บนดอยเชียงราย', 'mokkram' ) ),
		'privacy' => array( '', __( 'เว็บไร่หมอกครามเก็บข้อมูลอะไรจากฟอร์มติดต่อ ใช้ทำอะไร เก็บไว้นานแค่ไหน และขอลบได้อย่างไร', 'mokkram' ) ),
	);
	list( $title, $description ) = $texts[ $slug ];
	// add_post_meta แบบ unique ไม่ทับข้อความที่แก้ไว้แล้ว
	if ( $title ) {
		add_post_meta( $id, '_yoast_wpseo_title', $title, true );
	}
	add_post_meta( $id, '_yoast_wpseo_metadesc', $description, true );
}

// หน้าที่ไม่มีรูปของตัวเอง ใช้ภาพดอยเป็นภาพตอนแชร์ลิงก์ (Yoast SEO)
add_action(
	'wpseo_add_opengraph_additional_images',
	function ( $images ) {
		if ( ! $images->has_images() ) {
			$images->add_image( get_theme_file_uri( 'assets/images/ridge.jpg' ) );
		}
	}
);

// ไอคอนบนแท็บเป็นรูปถุงกาแฟ ถ้าตั้งไอคอนเองที่ การตั้งค่า → ทั่วไป จะใช้อันนั้นแทน
add_filter(
	'get_site_icon_url',
	function ( $url, $size ) {
		// 180 คือไอคอนบนหน้าจอโฮมของ iPhone ซึ่งต้องมีพื้นหลังทึบ
		$file = 180 === (int) $size ? 180 : ( $size <= 32 ? 32 : 192 );
		$file = "assets/images/icon-$file.png";
		return $url ?: get_theme_file_uri( $file ) . '?ver=' . mokkram_version( $file );
	},
	10,
	2
);

// เปิดใช้ธีมครั้งแรกแล้วมีหน้าครบให้แก้ทันที หน้าที่มีอยู่แล้วจะไม่ไปยุ่ง
function mokkram_create_pages(): void {
	$titles = array(
		'home'    => 'หน้าแรก',
		'about'   => 'เกี่ยวกับเรา',
		'process' => 'การผลิต',
		'contact' => 'ติดต่อเรา',
		'news'    => 'ข่าวจากไร่',
		'privacy' => 'นโยบายความเป็นส่วนตัว',
	);
	if ( 'page' === get_option( 'show_on_front' ) ) {
		unset( $titles['home'] );
	}

	// สร้างหน้าว่างให้ครบก่อน แล้วค่อยใส่เนื้อหา ลิงก์ระหว่างหน้าจะได้ถูกต้อง
	$ids = array();
	foreach ( $titles as $slug => $title ) {
		if ( get_page_by_path( $slug ) ) {
			continue;
		}
		$ids[ $slug ] = wp_insert_post(
			array(
				'post_type'   => 'page',
				'post_status' => 'publish',
				'post_title'  => $title,
				'post_name'   => $slug,
			)
		);
	}

	// เนื้อหามาจากไฟล์ธีมเอง จึงข้ามตัวกรอง ไม่งั้นแผนที่จะถูกตัดทิ้งถ้าไม่มีผู้ดูแลล็อกอินอยู่
	kses_remove_filters();
	$patterns = WP_Block_Patterns_Registry::get_instance();
	foreach ( array_filter( $ids ) as $slug => $id ) {
		mokkram_set_page_seo( $id, $slug );
		$pattern = $patterns->get_registered( 'home' === $slug ? 'mokkram/home' : "mokkram/page-$slug" );
		if ( ! $pattern ) {
			continue;
		}
		wp_update_post(
			array(
				'ID'            => $id,
				'post_content'  => wp_slash( $pattern['content'] ),
				'page_template' => in_array( $slug, array( 'home', 'privacy' ), true ) ? '' : 'page-wide',
			)
		);
	}

	kses_init();

	if ( ! empty( $ids['home'] ) ) {
		update_option( 'page_on_front', $ids['home'] );
		update_option( 'show_on_front', 'page' );
	}
	if ( ! empty( $ids['news'] ) && ! get_option( 'page_for_posts' ) ) {
		update_option( 'page_for_posts', $ids['news'] );
	}
	if ( ! empty( $ids['privacy'] ) && 'publish' !== get_post_status( (int) get_option( 'wp_page_for_privacy_policy' ) ) ) {
		update_option( 'wp_page_for_privacy_policy', $ids['privacy'] );
	}
}
add_action( 'after_switch_theme', 'mokkram_create_pages' );
