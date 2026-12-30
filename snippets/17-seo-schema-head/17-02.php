<?php
/**
 * 17-02 · Canonical URL.
 *
 * @package PracticalCodeLibrary
 */

/**
 * Canonical URL.
 */
function mysite_canonical_url() {
	if ( is_singular() ) {
		echo '<link rel="canonical" href="' . esc_url( get_permalink() ) . '">' . "\n";
	}
}
add_action( 'wp_head', 'mysite_canonical_url' );
