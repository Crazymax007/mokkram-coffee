<?php
/**
 * เมนู "ช่องทางติดต่อ": แก้เบอร์โทร อีเมล LINE และ Facebook ที่เดียว เปลี่ยนทุกจุดในเว็บทั้งสองภาษา
 * บล็อกในหน้าเว็บผูกกับค่าเหล่านี้ด้วย Block Bindings ชื่อ mokkram/contact
 */

defined( 'ABSPATH' ) || exit;

const MOKKRAM_CONTACT = 'mokkram_contact';

// ยังไม่เคยบันทึก ใช้ข้อมูลตัวอย่าง
function mokkram_contact( string $key ): string {
	$values = (array) get_option( MOKKRAM_CONTACT, array() ) + array(
		'phone'    => '053-000-000',
		'email'    => 'hello@example.com',
		'line'     => 'https://line.me/',
		'facebook' => 'https://www.facebook.com/',
	);
	return (string) ( $values[ $key ] ?? '' );
}

function mokkram_contact_url( string $key ): string {
	$value = mokkram_contact( $key );
	return match ( $key ) {
		'phone' => 'tel:' . preg_replace( '/[^\d+]/', '', $value ),
		'email' => 'mailto:' . $value,
		default => $value,
	};
}

/* ---------- แสดงบนหน้าเว็บ ---------- */

add_action(
	'init',
	function () {
		register_block_bindings_source(
			'mokkram/contact',
			array(
				'label'              => 'ช่องทางติดต่อ (แก้ที่เมนู ช่องทางติดต่อ)',
				'get_value_callback' => 'mokkram_contact_binding',
			)
		);
	}
);

// ปุ่มใช้แค่ลิงก์ ส่วนข้อความใช้ถ้อยคำเดิมในบล็อก เปลี่ยนเฉพาะลิงก์และเบอร์หรืออีเมลที่แสดง
function mokkram_contact_binding( array $args, WP_Block $block, string $attribute ) {
	$key = $args['key'] ?? '';
	if ( 'url' === $attribute ) {
		return mokkram_contact_url( $key );
	}
	$tags = new WP_HTML_Tag_Processor( preg_replace( '~^\s*<(li|p)\b[^>]*>|</(li|p)>\s*$~', '', $block->parsed_block['innerHTML'] ) );
	if ( $tags->next_tag( 'a' ) ) {
		$tags->set_attribute( 'href', mokkram_contact_url( $key ) );
	}
	$shown = array(
		'phone' => '~\+?\d[\d\s-]{6,}\d(?=</a>)~',
		'email' => '~[^\s<>"]+@[^\s<>"]+(?=</a>)~',
	);
	return isset( $shown[ $key ] )
		? preg_replace_callback( $shown[ $key ], fn() => esc_html( mokkram_contact( $key ) ), $tags->get_updated_html() )
		: $tags->get_updated_html();
}

// ช่องทางที่เว้นว่างไว้ ซ่อนทั้งปุ่มหรือทั้งบรรทัด
add_filter(
	'render_block',
	function ( string $html, array $block ): string {
		foreach ( $block['attrs']['metadata']['bindings'] ?? array() as $binding ) {
			if ( 'mokkram/contact' === ( $binding['source'] ?? '' ) && '' === mokkram_contact( $binding['args']['key'] ?? '' ) ) {
				return '';
			}
		}
		return $html;
	},
	10,
	2
);

/* ---------- หน้าตั้งค่าในหลังบ้าน ---------- */

add_action(
	'admin_menu',
	function () {
		add_menu_page( 'ช่องทางติดต่อ', 'ช่องทางติดต่อ', 'publish_pages', MOKKRAM_CONTACT, 'mokkram_contact_page', 'dashicons-phone', 6 );
	}
);
add_filter( 'option_page_capability_' . MOKKRAM_CONTACT, fn() => 'publish_pages' );
add_action(
	'admin_init',
	fn() => register_setting(
		MOKKRAM_CONTACT,
		MOKKRAM_CONTACT,
		array(
			'type'              => 'array',
			'sanitize_callback' => 'mokkram_contact_sanitize',
		)
	)
);

// ค่าที่ผิดรูปแบบจะไม่ถูกบันทึก ใช้ค่าเดิมต่อและบอกให้แก้
function mokkram_contact_sanitize( $input ): array {
	// ไม่ใช้ sanitize_text_field เพราะตัดรหัสอย่าง %40 ออกจากลิงก์ แต่ละช่องตรวจรูปแบบเองอยู่แล้ว
	$input = array_map( fn( $value ) => is_string( $value ) ? trim( $value ) : '', (array) $input );
	$clean = array();
	$reject = function ( string $key, string $message ) use ( &$clean ) {
		$clean[ $key ] = mokkram_contact( $key );
		add_settings_error( MOKKRAM_CONTACT, $key, $message );
	};

	$phone = $input['phone'] ?? '';
	if ( '' === $phone || ( preg_match( '/^\+?\d[\d\s-]+$/', $phone ) && strlen( preg_replace( '/\D/', '', $phone ) ) >= 9 ) ) {
		$clean['phone'] = $phone;
	} else {
		$reject( 'phone', 'เบอร์โทรต้องเป็นตัวเลขอย่างน้อย 9 หลัก ยังใช้เบอร์เดิมอยู่' );
	}

	// หน้านโยบายความเป็นส่วนตัวต้องมีอีเมลให้ติดต่อ จึงเว้นว่างไม่ได้
	if ( is_email( $input['email'] ?? '' ) ) {
		$clean['email'] = $input['email'];
	} else {
		$reject( 'email', 'อีเมลไม่ถูกต้อง ยังใช้อีเมลเดิมอยู่' );
	}

	$line = $input['line'] ?? '';
	if ( preg_match( '/^@[\w.-]+$/', $line ) ) {
		$line = 'https://line.me/R/ti/p/' . rawurlencode( $line ); // ใส่แค่ไอดี LINE OA ก็ได้
	}
	foreach ( array( 'line' => array( $line, 'LINE', array( 'line.me', 'lin.ee' ) ), 'facebook' => array( $input['facebook'] ?? '', 'Facebook', array( 'facebook.com', 'fb.com', 'm.me' ) ) ) as $key => list( $url, $name, $hosts ) ) {
		$host = preg_replace( '/^(www|m|page)\./', '', strtolower( (string) wp_parse_url( $url, PHP_URL_HOST ) ) );
		if ( '' === $url || ( str_starts_with( $url, 'https://' ) && in_array( $host, $hosts, true ) ) ) {
			$clean[ $key ] = esc_url_raw( $url );
		} else {
			$reject( $key, "ลิงก์ $name ไม่ถูกต้อง ต้องขึ้นต้นด้วย https:// ยังใช้ลิงก์เดิมอยู่" );
		}
	}
	return $clean;
}

function mokkram_contact_page(): void {
	$fields = array(
		'phone'    => array( 'เบอร์โทร', 'tel', 'เช่น 053-000-000 เว้นว่างไว้ถ้าไม่ต้องการแสดง' ),
		'email'    => array( 'อีเมล', 'email', 'แสดงในหน้าติดต่อ ท้ายเว็บ และนโยบายความเป็นส่วนตัว' ),
		'line'     => array( 'LINE', 'text', 'ใส่ไอดี LINE OA เช่น @mokkram หรือลิงก์ที่ขึ้นต้นด้วย https://lin.ee/ เว้นว่างไว้เพื่อซ่อนปุ่ม' ),
		'facebook' => array( 'Facebook', 'url', 'ลิงก์หน้าเพจ เช่น https://www.facebook.com/ชื่อเพจ เว้นว่างไว้เพื่อซ่อน' ),
	);
	?>
	<div class="wrap">
		<h1>ช่องทางติดต่อ</h1>
		<?php settings_errors(); ?>
		<p>แก้ที่นี่ที่เดียว ปุ่มและลิงก์ในหน้าติดต่อ ท้ายเว็บ และหน้านโยบายจะเปลี่ยนตามทั้งไทยและอังกฤษ</p>
		<form method="post" action="options.php">
			<?php settings_fields( MOKKRAM_CONTACT ); ?>
			<table class="form-table" role="presentation">
				<?php foreach ( $fields as $key => list( $label, $type, $help ) ) : ?>
				<tr>
					<th scope="row"><label for="contact-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label></th>
					<td>
						<input class="regular-text" id="contact-<?php echo esc_attr( $key ); ?>" type="<?php echo esc_attr( $type ); ?>" name="<?php echo esc_attr( MOKKRAM_CONTACT . "[$key]" ); ?>" value="<?php echo esc_attr( mokkram_contact( $key ) ); ?>" aria-describedby="help-<?php echo esc_attr( $key ); ?>">
						<p class="description" id="help-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $help ); ?></p>
					</td>
				</tr>
				<?php endforeach; ?>
			</table>
			<?php submit_button( 'บันทึก' ); ?>
		</form>
		<p>อีเมลที่รับข้อความจากฟอร์มเป็นคนละค่ากัน แก้ที่เมนู Contact → Contact Forms แท็บ Mail</p>
	</div>
	<?php
}
