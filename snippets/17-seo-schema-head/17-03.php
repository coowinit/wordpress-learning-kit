<?php
/**
 * 17-03 · Open Graph 基础信息.
 *
 * @package PracticalCodeLibrary
 */

/**
 * Open Graph 基础信息.
 */
function mysite_open_graph_tags() {
	if ( ! is_singular() ) {
		return;
	}

	echo '<meta property="og:title" content="' . esc_attr( get_the_title() ) . '">' . "\n";
	echo '<meta property="og:url" content="' . esc_url( get_permalink() ) . '">' . "\n";

	if ( has_post_thumbnail() ) {
		echo '<meta property="og:image" content="' . esc_url( get_the_post_thumbnail_url( null, 'large' ) ) . '">' . "\n";
	}
}
add_action( 'wp_head', 'mysite_open_graph_tags' );
