<?php
/**
 * 11-04 · 在 body class 中标记 Elementor 页面.
 *
 * @package PracticalCodeLibrary
 */

/**
 * 在 body class 中标记 Elementor 页面.
 *
 * @param array $classes 样式类.
 */
function mysite_elementor_body_class( $classes ) {
	if ( did_action( 'elementor/loaded' ) && is_singular() ) {
		$classes[] = 'has-elementor-support';
	}

	return $classes;
}
add_filter( 'body_class', 'mysite_elementor_body_class' );
