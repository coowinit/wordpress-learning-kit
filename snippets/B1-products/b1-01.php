<?php
/**
 * B1-01 · products.
 *
 * @package WPLBusiness
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	static function () {
		register_post_type(
			'wpl_product',
			array(
				'label'        => 'B2B 产品',
				'public'       => true,
				'has_archive'  => true,
				'rewrite'      => array( 'slug' => 'b2b-products' ),
				'show_in_rest' => true,
				'menu_icon'    => 'dashicons-products',
				'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
			)
		);
		register_taxonomy(
			'wpl_series',
			'wpl_product',
			array(
				'label'        => '产品系列',
				'public'       => true,
				'hierarchical' => true,
				'show_in_rest' => true,
				'rewrite'      => array( 'slug' => 'b2b-series' ),
			)
		);
	}
);
