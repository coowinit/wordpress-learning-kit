<?php
/**
 * 16-01 · admin-ajax 基础回调.
 *
 * @package PracticalCodeLibrary
 */

/**
 * Admin-ajax 基础回调.
 */
function mysite_ajax_get_message() {
	check_ajax_referer( 'mysite_ajax_nonce', 'nonce' );

	wp_send_json_success(
		array(
			'message' => 'Hello from WordPress AJAX.',
		)
	);
}
add_action( 'wp_ajax_mysite_get_message', 'mysite_ajax_get_message' );
add_action( 'wp_ajax_nopriv_mysite_get_message', 'mysite_ajax_get_message' );
