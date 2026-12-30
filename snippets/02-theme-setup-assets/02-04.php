<?php
/**
 * 02-04 · 按需加载：只在联系页面加载表单 JS.
 *
 * @package PracticalCodeLibrary
 */

/**
 * 按需加载：只在联系页面加载表单 JS.
 */
function mysite_enqueue_contact_assets() {
	if ( ! is_page( 'contact' ) ) {
		return;
	}

	wp_enqueue_script(
		'mysite-contact',
		get_stylesheet_directory_uri() . '/assets/js/contact.js',
		array(),
		'1.0.0',
		true
	);
}
add_action( 'wp_enqueue_scripts', 'mysite_enqueue_contact_assets' );
