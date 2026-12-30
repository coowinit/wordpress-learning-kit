<?php
/**
 * 09-02 · 包裹内容短代码.
 *
 * @package PracticalCodeLibrary
 */

/**
 * 包裹内容短代码.
 *
 * @param array|string $atts 短代码属性.
 * @param string|null  $content 包裹的内容.
 */
function mysite_notice_shortcode( $atts, $content = '' ) {
	$atts = shortcode_atts(
		array(
			'type' => 'info',
		),
		$atts,
		'mysite_notice'
	);

	return '<div class="notice notice-' . esc_attr( $atts['type'] ) . '">' . wp_kses_post( do_shortcode( $content ) ) . '</div>';
}
add_shortcode( 'mysite_notice', 'mysite_notice_shortcode' );
