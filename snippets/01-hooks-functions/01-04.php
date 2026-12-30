<?php
/**
 * 01-04 · 移除 hook：取消某个回调.
 *
 * @package PracticalCodeLibrary
 */

/**
 * 移除 hook：取消某个回调.
 */
function mysite_remove_parent_theme_feature() {
	remove_action( 'wp_footer', 'parent_theme_footer_credit' );
}
add_action( 'after_setup_theme', 'mysite_remove_parent_theme_feature', 20 );
