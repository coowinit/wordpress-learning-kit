<?php
/**
 * B5-04 · regions.
 *
 * @package WPLBusiness
 */

defined( 'ABSPATH' ) || exit;

add_shortcode(
	'wpl_regions',
	static function () {
		$id      = get_the_ID();
		$regions = wpl_markets();
		$current = get_post_meta( $id, '_wpl_market', true );
		if ( ! isset( $regions[ $current ] ) || post_password_required( $id ) ) {
			return '';
		}
		$links = array();
		foreach ( wpl_versions( $id ) as $tag => $other ) {
			if ( $other !== $id ) {
				$links[] = '<a hreflang="' . esc_attr( $tag ) . '" href="' . esc_url( get_permalink( $other ) ) . '">' . esc_html( $regions[ $tag ][0] ) . '</a>';
			}
		}
		$links[] = '<a href="' . esc_url( home_url( $regions[ $current ][1] ) ) . '">' . esc_html( $regions[ $current ][0] ) . ' · ' . wpl_label( 'Contact', $id ) . '</a>';
		return '<nav aria-label="' . esc_attr( wpl_label( 'Markets', get_the_ID() ) ) . '">' . implode( ' / ', $links ) . '</nav>';
	}
);
