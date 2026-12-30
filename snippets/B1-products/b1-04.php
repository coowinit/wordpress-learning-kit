<?php
/**
 * B1-04 · products.
 *
 * @package WPLBusiness
 */

defined( 'ABSPATH' ) || exit;

add_shortcode(
	'wpl_specs',
	static function () {
		$id = get_the_ID();
		if ( 'wpl_product' !== get_post_type( $id ) || post_password_required( $id ) ) {
			return '';
		}
		$html = '';
		foreach ( array(
			'sku'     => 'Model',
			'finish'  => 'Finish',
			'section' => 'Profile',
		) as $key => $label ) {
			$value = get_post_meta( $id, '_wpl_' . $key, true );
			if ( '' !== $value ) {
				$html .= '<dt>' . esc_html( wpl_label( $label, $id ) ) . '</dt><dd>' . esc_html( $value ) . '</dd>';
			}
		}
		$url = esc_url( get_post_meta( $id, '_wpl_pdf', true ), array( 'https' ) );
		return ( $html ? '<dl>' . $html . '</dl>' : '' ) .
		( $url ? '<a href="' . $url . '">' . esc_html( wpl_label( 'Technical sheet (PDF)', $id ) ) . '</a>' : '' );
	}
);
