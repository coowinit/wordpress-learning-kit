<?php
/**
 * 13-02 · 处理 admin-post 表单.
 *
 * @package PracticalCodeLibrary
 */

/**
 * 校验并保存询盘，记录邮件处理状态.
 */
function mysite_process_contact() {
	if ( 'POST' !== sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ?? '' ) )
		|| ! isset( $_POST['mysite_contact_nonce'] ) || ! is_string( $_POST['mysite_contact_nonce'] )
		|| ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['mysite_contact_nonce'] ) ), 'mysite_contact_form' ) ) {
		return new WP_Error( 'request', '请刷新表单后重试。', 403 );
	}

	$name    = isset( $_POST['name'] ) && is_string( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$email   = isset( $_POST['email'] ) && is_string( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$message = isset( $_POST['message'] ) && is_string( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';
	if ( '' === $name || ! is_email( $email ) || ! filter_var( wp_unslash( $_POST['email'] ), FILTER_VALIDATE_EMAIL ) || '' === $message
		|| strlen( $name ) > 300 || strlen( $email ) > 254 || strlen( $message ) > 15000 ) {
		return new WP_Error( 'fields', '请检查姓名、邮箱和留言内容或缩短输入。', 400 );
	}
	if ( ! function_exists( 'mysite_save_submission' ) || ! post_type_exists( 'contact_submission' ) ) {
		return new WP_Error( 'setup', '暂时无法接收留言，请稍后再试。', 503 );
	}

	$id = mysite_save_submission( $name, $email, $message );
	if ( is_wp_error( $id ) || ! $id ) {
		return new WP_Error( 'storage', '保存失败，请稍后重试。', 503 );
	}

	$sent = wp_mail(
		get_option( 'admin_email' ),
		'New enquiry #' . $id,
		"Name: {$name}\nEmail: {$email}\nMessage:\n{$message}",
		array( 'Reply-To: ' . $email )
	);
	update_post_meta( $id, '_notification', $sent ? 'accepted' : 'failed' );
	if ( ! $sent ) {
		do_action( 'mysite_notification_failed', $id, 'mail_failed' );
	}
	// 已保存即受理。邮件系统接受请求不代表收件人已收到.
	return $id;
}

/**
 * 处理 admin-post 表单.
 */
function mysite_handle_contact_form() {
	$result = mysite_process_contact();
	if ( is_wp_error( $result ) ) {
		wp_die( esc_html( $result->get_error_message() ), '', array( 'response' => absint( $result->get_error_data() ) ) );
	}
	wp_safe_redirect( home_url( '/thank-you/' ), 303 );
	exit;
}
add_action( 'admin_post_mysite_contact_form', 'mysite_handle_contact_form' );
add_action( 'admin_post_nopriv_mysite_contact_form', 'mysite_handle_contact_form' );
