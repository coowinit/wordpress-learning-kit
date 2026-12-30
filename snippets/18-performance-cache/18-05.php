<?php
/**
 * 18-05 · 移除 emoji 脚本.
 *
 * @package PracticalCodeLibrary
 */

/**
 * 移除 emoji 脚本.
 */
function mysite_disable_emoji_assets() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
}
add_action( 'init', 'mysite_disable_emoji_assets' );
