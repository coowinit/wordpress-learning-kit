<?php
/**
 * 16-05 · REST 参数清理.
 *
 * @package PracticalCodeLibrary
 */

/**
 * REST 参数清理.
 *
 * @param WP_REST_Request $request 请求对象.
 */
function mysite_rest_save_settings( WP_REST_Request $request ) {
	$raw = $request->get_param( 'phone' );
	if ( ! is_string( $raw ) || ! preg_match( '/^\+?[0-9 ()-]{5,32}$/D', trim( $raw ) )
		|| strlen( preg_replace( '/[^0-9]/', '', $raw ) ) < 5 ) {
		return new WP_Error( 'invalid_phone', '请检查电话号码。', array( 'status' => 400 ) );
	}

	$phone = sanitize_text_field( trim( $raw ) );
	update_option( 'mysite_phone', $phone );
	if ( get_option( 'mysite_phone' ) !== $phone ) {
		return new WP_Error( 'save_failed', '保存失败。', array( 'status' => 500 ) );
	}
	return rest_ensure_response( array( 'success' => true ) );
}
