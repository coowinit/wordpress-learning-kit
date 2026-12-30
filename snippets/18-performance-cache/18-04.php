<?php
/**
 * 18-04 · 只在需要页面加载重资源.
 *
 * @package PracticalCodeLibrary
 */

/**
 * 只在需要页面加载重资源.
 */
function mysite_load_map_assets() {
	if ( ! is_page( 'contact' ) ) {
		return;
	}

	wp_enqueue_script( 'mysite-map', get_stylesheet_directory_uri() . '/assets/js/map.js', array(), '1.0.0', true );
}
add_action( 'wp_enqueue_scripts', 'mysite_load_map_assets' );
