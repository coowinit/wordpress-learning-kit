<?php
/**
 * 11-03 · Elementor 前台加载额外脚本.
 *
 * @package PracticalCodeLibrary
 */

/**
 * Elementor 前台加载额外脚本.
 */
function mysite_elementor_frontend_assets() {
	wp_enqueue_script(
		'mysite-elementor-enhance',
		get_stylesheet_directory_uri() . '/assets/js/elementor-enhance.js',
		array(),
		'1.0.0',
		true
	);
}
add_action( 'elementor/frontend/after_enqueue_scripts', 'mysite_elementor_frontend_assets' );
