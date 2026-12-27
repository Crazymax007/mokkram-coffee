<?php
/**
 * ฟอร์มติดต่อตั้งต้นสำหรับ Contact Form 7 ฉบับไทยและอังกฤษ
 * สร้างให้ครั้งเดียว หลังจากนั้นแก้หรือลบได้ที่เมนู ติดต่อ (Contact) ในหลังบ้าน
 */

defined( 'ABSPATH' ) || exit;

function mokkram_contact_forms(): array {
	return array(
		array(
			'title'    => 'ฟอร์มติดต่อ',
			'locale'   => 'th',
			'form'     => '<label> ชื่อ
[text* your-name autocomplete:name] </label>

<label> เบอร์โทรหรืออีเมล
[text* your-contact] </label>

<label> ติดต่อเรื่อง
[select* your-topic first_as_label "เลือกเรื่อง" "ซื้อกาแฟ" "คู่ค้าและสารกาแฟ" "เข้าชมไร่หรือเวิร์กช็อป" "เรื่องอื่น"] </label>

<label> ข้อความ
[textarea* your-message x5] </label>

[acceptance consent] ยินยอมให้ไร่เก็บข้อมูลนี้ไว้เพื่อติดต่อกลับ [/acceptance]

[submit "ส่งข้อความ"]',
			'body'     => "ชื่อ: [your-name]\nติดต่อกลับ: [your-contact]\nเรื่อง: [your-topic]\n\n[your-message]\n\n-- \nส่งจากฟอร์มติดต่อ [_url]",
			'messages' => array(
				'mail_sent_ok'     => 'ได้รับข้อความแล้ว เราจะติดต่อกลับตามช่องทางที่ให้ไว้',
				'mail_sent_ng'     => 'ส่งไม่สำเร็จ ลองอีกครั้ง หรือโทรหาเราแทนก็ได้',
				'spam'             => 'ส่งไม่สำเร็จ ลองอีกครั้ง หรือโทรหาเราแทนก็ได้',
				'validation_error' => 'ยังกรอกไม่ครบ ดูช่องที่มีข้อความสีแดง',
				'accept_terms'     => 'ต้องยินยอมก่อน เราจึงจะเก็บข้อมูลเพื่อติดต่อกลับได้',
				'invalid_required' => 'กรุณากรอกช่องนี้',
				'invalid_too_long' => 'ข้อความยาวเกินไป',
				'invalid_email'    => 'ใส่เบอร์โทรอย่างน้อย 9 หลัก หรืออีเมลให้ครบ',
			),
		),
		array(
			'title'    => 'Contact form',
			'locale'   => 'en_US',
			'form'     => '<label> Name
[text* your-name autocomplete:name] </label>

<label> Phone or email
[text* your-contact] </label>

<label> What is it about?
[select* your-topic first_as_label "Choose a topic" "Buying coffee" "Trade and green coffee" "Farm visit or workshop" "Something else"] </label>

<label> Message
[textarea* your-message x5] </label>

[acceptance consent] The farm may keep these details to reply to me [/acceptance]

[submit "Send message"]',
			'body'     => "Name: [your-name]\nReply to: [your-contact]\nTopic: [your-topic]\n\n[your-message]\n\n-- \nSent from the contact form [_url]",
			'messages' => array(
				'mail_sent_ok'     => 'We have your message and will reply using the details you gave.',
				'mail_sent_ng'     => 'Your message was not sent. Try again, or call us instead.',
				'spam'             => 'Your message was not sent. Try again, or call us instead.',
				'validation_error' => 'Something is missing. Check the fields marked in red.',
				'accept_terms'     => 'We need your consent to keep these details and reply.',
				'invalid_required' => 'Please fill in this field.',
				'invalid_too_long' => 'This is too long.',
				'invalid_email'    => 'Enter a full email address, or a phone number with at least 9 digits.',
			),
		),
	);
}

add_action(
	'admin_init',
	function () {
		if ( ! function_exists( 'wpcf7_save_contact_form' ) || get_option( 'mokkram_forms_created' ) ) {
			return;
		}
		update_option( 'mokkram_forms_created', 1 );
		foreach ( mokkram_contact_forms() as $form ) {
			wpcf7_save_contact_form(
				array(
					'title'               => $form['title'],
					'locale'              => $form['locale'],
					'form'                => $form['form'],
					'mail'                => array(
						'subject'            => '[your-topic] [your-name]',
						'sender'             => '[_site_title] <' . WPCF7_ContactFormTemplate::from_email() . '>',
						'recipient'          => '[_site_admin_email]',
						'additional_headers' => '',
						'body'               => $form['body'],
					),
					'messages'            => $form['messages'] + WPCF7_ContactFormTemplate::messages(),
					'additional_settings' => "acceptance_as_validation: on\nflamingo_email: \"[your-contact]\"\nflamingo_subject: \"[your-topic]\"",
				)
			);
		}
	}
);

// ช่องเดียวรับได้ทั้งเบอร์โทรและอีเมล จึงต้องตรวจเอง
function mokkram_valid_contact( string $value ): bool {
	return is_email( $value ) || ( preg_match( '/^\+?[\d\s().-]+$/', $value ) && strlen( preg_replace( '/\D/', '', $value ) ) >= 9 );
}

add_filter(
	'wpcf7_validate_text*',
	function ( $result, $tag ) {
		$value = trim( wp_unslash( (string) ( $_POST['your-contact'] ?? '' ) ) );
		if ( 'your-contact' === $tag->name && '' !== $value && ! mokkram_valid_contact( $value ) ) {
			$result->invalidate( $tag, wpcf7_get_message( 'invalid_email' ) );
		}
		return $result;
	},
	20,
	2
);

// ลูกค้าให้อีเมลมา กดตอบกลับจากกล่องจดหมายได้เลย
add_filter(
	'wpcf7_mail_components',
	function ( array $mail ): array {
		$contact = WPCF7_Submission::get_instance()?->get_posted_data( 'your-contact' );
		if ( is_string( $contact ) && is_email( $contact ) ) {
			$mail['additional_headers'] .= "\nReply-To: $contact";
		}
		return $mail;
	}
);
