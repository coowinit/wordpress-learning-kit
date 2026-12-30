<?php
/**
 * 14-02 · 创建和验证 nonce.
 *
 * @package PracticalCodeLibrary
 */

/**
 * 创建和验证 nonce.
 */
function mysite_action_nonce_field() {
	wp_nonce_field( 'mysite_save', 'mysite_nonce' );
}

/**
 * 校验管理员权限和请求来源.
 */
function mysite_check_action_request() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( '无权操作。', '', array( 'response' => 403 ) );
	}
	check_admin_referer( 'mysite_save', 'mysite_nonce' );
}
