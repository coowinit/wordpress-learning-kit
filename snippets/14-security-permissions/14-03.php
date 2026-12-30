<?php
/**
 * 14-03 · sanitize 输入.
 *
 * @package PracticalCodeLibrary
 */

// 仅在后台表单处理回调中使用，渲染时配套 14-02 的 nonce 字段.
if ( ! current_user_can( 'manage_options' ) ) {
	wp_die( '无权操作。' );
}
check_admin_referer( 'mysite_save', 'mysite_nonce' );
$name  = isset( $_POST['name'] ) && is_string( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
$email = isset( $_POST['email'] ) && is_string( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
$url   = isset( $_POST['url'] ) && is_string( $_POST['url'] ) ? esc_url_raw( wp_unslash( $_POST['url'] ) ) : '';
$text  = isset( $_POST['message'] ) && is_string( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';
