<?php
/**
 * 13-03 · AJAX 表单校验与回显.
 *
 * @package PracticalCodeLibrary
 */

/**
 * AJAX 表单校验与回显.
 */
function mysite_ajax_contact_form() {
	check_ajax_referer( 'mysite_ajax_nonce', 'nonce' );

	$name = isset( $_POST['name'] ) && is_string( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';

	if ( empty( $name ) ) {
		wp_send_json_error( array( 'message' => 'Name is required.' ) );
	}

	wp_send_json_success( array( 'message' => 'Thanks, ' . $name ) );
}
add_action( 'wp_ajax_mysite_contact', 'mysite_ajax_contact_form' );
add_action( 'wp_ajax_nopriv_mysite_contact', 'mysite_ajax_contact_form' );
