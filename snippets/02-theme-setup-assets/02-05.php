<?php
/**
 * 02-05 · 给 JavaScript 传递 ajax_url 和 nonce.
 *
 * @package PracticalCodeLibrary
 */

/**
 * 给 JavaScript 传递 ajax_url 和 nonce.
 */
function mysite_enqueue_ajax_script() {
	wp_enqueue_script(
		'mysite-ajax',
		get_stylesheet_directory_uri() . '/assets/js/ajax.js',
		array( 'jquery' ),
		'1.0.0',
		true
	);

	wp_localize_script(
		'mysite-ajax',
		'mysiteAjax',
		array(
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
			'nonce'   => wp_create_nonce( 'mysite_ajax_nonce' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'mysite_enqueue_ajax_script' );
