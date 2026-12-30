<?php
/**
 * B3-04 · seo.
 *
 * @package WPLBusiness
 */

defined( 'ABSPATH' ) || exit;

add_shortcode(
	'wpl_breadcrumbs',
	static function () {
		if ( ! is_singular( 'wpl_product' ) || post_password_required() ) {
			return '';
		}
		$path  = array(
			array( wpl_label( 'Home', get_the_ID() ), home_url( '/' ) ),
			array( wpl_label( 'Products', get_the_ID() ), get_post_type_archive_link( 'wpl_product' ) ),
			array( get_the_title(), get_permalink() ),
		);
		$links = array();
		foreach ( $path as $part ) {
			$links[] = '<a href="' . esc_url( $part[1] ) . '">' . esc_html( $part[0] ) . '</a>';
		}
		return '<nav aria-label="' . esc_attr( wpl_label( 'Breadcrumb', get_the_ID() ) ) . '">' . implode( ' / ', $links ) . '</nav>';
	}
);
add_action(
	'wp_head',
	static function () {
		if ( wpl_owns_head() && has_shortcode( get_post_field( 'post_content', get_queried_object_id() ), 'wpl_breadcrumbs' ) ) {
			$list = array();
			foreach ( array(
				home_url( '/' )                          => wpl_label( 'Home', get_queried_object_id() ),
				get_post_type_archive_link( 'wpl_product' ) => wpl_label( 'Products', get_queried_object_id() ),
				get_permalink( get_queried_object_id() ) => get_the_title( get_queried_object_id() ),
			) as $url => $name ) {
				$list[] = array(
					'@type'    => 'ListItem',
					'position' => count( $list ) + 1,
					'name'     => $name,
					'item'     => $url,
				);
			}
			wpl_jsonld(
				array(
					'@type'           => 'BreadcrumbList',
					'@id'             => get_permalink( get_queried_object_id() ) . '#breadcrumb',
					'itemListElement' => $list,
				)
			);
		}
	}
);
