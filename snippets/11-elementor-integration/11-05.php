<?php
/**
 * 11-05 · 避免 Elementor 页面重复加载主题模块.
 *
 * @package PracticalCodeLibrary
 */

/**
 * 避免 Elementor 页面重复加载主题模块.
 */
function mysite_skip_theme_slider_on_elementor() {
	if ( did_action( 'elementor/loaded' ) && is_page_template( 'elementor_header_footer' ) ) {
		return;
	}

	wp_enqueue_script(
		'mysite-slider',
		get_stylesheet_directory_uri() . '/assets/js/slider.js',
		array(),
		'1.0.0',
		true
	);
}
add_action( 'wp_enqueue_scripts', 'mysite_skip_theme_slider_on_elementor' );
