<?php
/**
 * 09-04 · 只在有短代码的页面加载 CSS.
 *
 * @package PracticalCodeLibrary
 */

/**
 * 只在有短代码的页面加载 CSS.
 */
function mysite_shortcode_assets() {
	global $post;

	if ( is_a( $post, 'WP_Post' ) && has_shortcode( $post->post_content, 'mysite_contact_card' ) ) {
		wp_enqueue_style(
			'mysite-contact-card',
			plugin_dir_url( __FILE__ ) . 'assets/contact-card.css',
			array(),
			'1.0.0'
		);
	}
}
add_action( 'wp_enqueue_scripts', 'mysite_shortcode_assets' );
