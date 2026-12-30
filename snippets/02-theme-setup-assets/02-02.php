<?php
/**
 * 02-02 · 加载主样式和脚本.
 *
 * @package PracticalCodeLibrary
 */

/**
 * 加载主样式和脚本.
 */
function mysite_enqueue_assets() {
	wp_enqueue_style(
		'mysite-style',
		get_stylesheet_uri(),
		array(),
		wp_get_theme()->get( 'Version' )
	);

	wp_enqueue_script(
		'mysite-main',
		get_stylesheet_directory_uri() . '/assets/js/main.js',
		array(),
		wp_get_theme()->get( 'Version' ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'mysite_enqueue_assets' );
