<?php
/**
 * 17-01 · 页面 meta description.
 *
 * @package PracticalCodeLibrary
 */

/**
 * 页面 meta description.
 */
function mysite_meta_description() {
	if ( is_singular() ) {
		$desc = get_the_excerpt();

		if ( $desc ) {
			echo '<meta name="description" content="' . esc_attr( wp_strip_all_tags( $desc ) ) . '">' . "\n";
		}
	}
}
add_action( 'wp_head', 'mysite_meta_description' );
