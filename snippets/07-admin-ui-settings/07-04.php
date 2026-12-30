<?php
/**
 * 07-04 · 后台提醒 Admin Notice.
 *
 * @package PracticalCodeLibrary
 */

/**
 * 后台提醒 Admin Notice.
 */
function mysite_backup_admin_notice() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	echo '<div class="notice notice-warning is-dismissible"><p>';
	echo esc_html__( '更新前请先备份网站。', 'mysite' );
	echo '</p></div>';
}
add_action( 'admin_notices', 'mysite_backup_admin_notice' );
