<?php
/**
 * 15-06 · 保存用户资料字段.
 *
 * @package PracticalCodeLibrary
 */

/**
 * 保存用户资料字段.
 *
 * @param int $user_id 用户编号.
 */
function mysite_save_user_profile_field( $user_id ) {
	if ( ! current_user_can( 'edit_user', $user_id ) ) {
		return false;
	}

	if ( ! isset( $_POST['mysite_department_nonce'] ) || ! is_string( $_POST['mysite_department_nonce'] )
		|| ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['mysite_department_nonce'] ) ), 'mysite_department_' . $user_id ) ) {
		return false;
	}
	if ( isset( $_POST['department'] ) && is_string( $_POST['department'] ) ) {
		update_user_meta( $user_id, 'department', wp_slash( sanitize_text_field( wp_unslash( $_POST['department'] ) ) ) );
	}
}
add_action( 'personal_options_update', 'mysite_save_user_profile_field' );
add_action( 'edit_user_profile_update', 'mysite_save_user_profile_field' );
