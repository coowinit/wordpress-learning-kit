<?php
/**
 * 10-05 · 给编辑器加载 JS.
 *
 * @package PracticalCodeLibrary
 */

/**
 * 给编辑器加载 JS.
 */
function mysite_block_editor_assets() {
	wp_enqueue_script(
		'mysite-editor',
		get_stylesheet_directory_uri() . '/assets/js/editor.js',
		array( 'wp-blocks', 'wp-dom-ready', 'wp-edit-post' ),
		'1.0.0',
		true
	);
}
add_action( 'enqueue_block_editor_assets', 'mysite_block_editor_assets' );
