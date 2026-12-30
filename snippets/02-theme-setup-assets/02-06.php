<?php
/**
 * 02-06 · 禁用不需要的区块样式示例.
 *
 * @package PracticalCodeLibrary
 */

/**
 * 禁用不需要的区块样式示例.
 */
function mysite_maybe_dequeue_block_styles() {
	if ( is_front_page() ) {
		wp_dequeue_style( 'wp-block-library' );
	}
}
add_action( 'wp_enqueue_scripts', 'mysite_maybe_dequeue_block_styles', 100 );
