<?php
/**
 * B3-03 · seo.
 *
 * @package WPLBusiness
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'wp_head',
	static function () {
		if ( ! wpl_owns_head() ) {
			return;
		}
		$id = get_queried_object_id();
		wpl_jsonld(
			array_filter(
				array(
					'@type'            => 'Product',
					'mainEntityOfPage' => array( '@id' => get_permalink( $id ) . '#webpage' ),
					'@id'              => get_permalink( $id ) . '#product',
					'url'              => get_permalink( $id ),
					'name'             => get_the_title( $id ),
					'description'      => wp_strip_all_tags( get_the_excerpt( $id ), true ),
					'image'            => get_the_post_thumbnail_url( $id, 'full' ),
					'sku'              => get_post_meta( $id, '_wpl_sku', true ),
				)
			)
		);
	}
);
