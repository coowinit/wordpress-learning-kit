<?php
/**
 * 11-06 · Elementor 中输出动态联系信息.
 *
 * @package PracticalCodeLibrary
 */

/**
 * Elementor 中输出动态联系信息.
 */
function mysite_phone_shortcode() {
	$phone = get_option( 'mysite_phone', '+61 0000 0000' );

	return '<a href="tel:' . esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ) . '">' . esc_html( $phone ) . '</a>';
}
add_shortcode( 'mysite_phone', 'mysite_phone_shortcode' );
