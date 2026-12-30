<?php
/**
 * 02-03 · 使用 filemtime 解决缓存问题.
 *
 * @package PracticalCodeLibrary
 */

/**
 * 使用 filemtime 解决缓存问题.
 */
function mysite_enqueue_versioned_css() {
	$file = get_stylesheet_directory() . '/assets/css/site.css';

	wp_enqueue_style(
		'mysite-site',
		get_stylesheet_directory_uri() . '/assets/css/site.css',
		array(),
		file_exists( $file ) ? filemtime( $file ) : '1.0.0'
	);
}
add_action( 'wp_enqueue_scripts', 'mysite_enqueue_versioned_css' );
