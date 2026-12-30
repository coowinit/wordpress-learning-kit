<?php
/**
 * 07-06 · 只在设置页加载后台 CSS.
 *
 * @package PracticalCodeLibrary
 */

/**
 * 只在设置页加载后台 CSS.
 *
 * @param string $hook 后台页面标识.
 */
function mysite_admin_assets( $hook ) {
	if ( 'settings_page_mysite-settings' !== $hook ) {
		return;
	}

	wp_enqueue_style(
		'mysite-admin',
		plugin_dir_url( __FILE__ ) . 'assets/admin.css',
		array(),
		'1.0.0'
	);
}
add_action( 'admin_enqueue_scripts', 'mysite_admin_assets' );
