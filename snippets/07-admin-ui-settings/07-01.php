<?php
/**
 * 07-01 · 添加后台设置页.
 *
 * @package PracticalCodeLibrary
 */

/**
 * 添加后台设置页.
 */
function mysite_add_admin_menu() {
	add_options_page(
		'My Site Settings',
		'My Site Settings',
		'manage_options',
		'mysite-settings',
		'mysite_render_settings_page'
	);
}
add_action( 'admin_menu', 'mysite_add_admin_menu' );
