<?php
/**
 * 09-01 · 基础短代码.
 *
 * @package PracticalCodeLibrary
 */

/**
 * 基础短代码.
 *
 * @param array|string $atts 短代码属性.
 */
function mysite_button_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'text' => 'Learn More',
			'url'  => '#',
		),
		$atts,
		'mysite_button'
	);

	return '<a class="btn" href="' . esc_url( $atts['url'] ) . '">' . esc_html( $atts['text'] ) . '</a>';
}
add_shortcode( 'mysite_button', 'mysite_button_shortcode' );
