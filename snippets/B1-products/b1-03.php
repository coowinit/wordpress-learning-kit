<?php
/**
 * B1-03 · products.
 *
 * @package WPLBusiness
 */

defined( 'ABSPATH' ) || exit;

/**
 * Shared query for the public list and the diagnostic tool.
 *
 * @param array|string $atts Shortcode attributes.
 */
function wpl_catalog_query( $atts ) {
	$args       = shortcode_atts(
		array(
			'series' => '',
			'market' => '',
			'limit'  => 12,
		),
		$atts
	);
		$series = sanitize_title( $args['series'] );
		$market = sanitize_text_field( $args['market'] );
	if ( '' !== $args['market'] && ( ! function_exists( 'wpl_markets' ) || ! isset( wpl_markets()[ $market ] ) ) ) {
		return array();
	}
		$query = array(
			'post_type'        => 'wpl_product',
			'post_status'      => 'publish',
			'has_password'     => false,
			'posts_per_page'   => min( 48, max( 1, absint( $args['limit'] ) ) ),
			'fields'           => 'ids',
			'orderby'          => 'ID',
			'order'            => 'DESC',
			'suppress_filters' => false,
		);
		if ( $series ) {
			$query['tax_query'] = array(
				array(
					'taxonomy' => 'wpl_series',
					'field'    => 'slug',
					'terms'    => $series,
				),
			);
		}
		if ( $market ) {
			$query['meta_key']   = '_wpl_market';
			$query['meta_value'] = $market;
		}

		return $query;
}
add_shortcode(
	'wpl_catalog',
	static function ( $atts ) {
		$query = wpl_catalog_query( $atts );
		if ( ! $query ) {
			return '<p>No matching products.</p>';
		}
		$ids  = apply_filters( 'wpl_catalog_ids', null, $query );
		$html = '';
		foreach ( is_array( $ids ) ? $ids : get_posts( $query ) as $id ) {
			if ( 'publish' !== get_post_status( $id ) || get_post_field( 'post_password', $id ) ) {
				continue;
			}
			$html .= '<li><a href="' . esc_url( get_permalink( $id ) ) . '">' .
			get_the_post_thumbnail( $id, 'thumbnail' ) . esc_html( get_the_title( $id ) ) .
			'</a> ' . esc_html( get_post_meta( $id, '_wpl_sku', true ) ) . '</li>';
		}
		return $html ? '<ul class="wpl-products">' . $html . '</ul>' : '<p>No matching products.</p>';
	}
);
