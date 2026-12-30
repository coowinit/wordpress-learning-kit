<?php
/**
 * 11-01 · 判断 Elementor 是否启用.
 *
 * @package PracticalCodeLibrary
 */

/**
 * 在插件加载后检测 Elementor 状态.
 */
function mysite_check_elementor() {
	require_once ABSPATH . 'wp-admin/includes/plugin.php';

	if ( is_plugin_active( 'elementor/elementor.php' ) ) {
		do_action( 'mysite_elementor_ready' );
	}
}
add_action( 'init', 'mysite_check_elementor' );
