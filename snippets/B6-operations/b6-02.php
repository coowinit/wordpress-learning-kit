<?php
/**
 * B6-02 · operations.
 *
 * @package WPLBusiness
 */

defined( 'ABSPATH' ) || exit;

/**
 * Rotate the product list generation after public catalog changes.
 */
function wpl_bump_catalog() {
	update_option( 'wpl_revision', wp_generate_uuid4(), false );
}
add_action( 'save_post_wpl_product', 'wpl_bump_catalog', 100 );
add_action(
	'deleted_post',
	static function ( $id, $post ) {
		if ( 'wpl_product' === $post->post_type ) {
			wpl_bump_catalog();
		}
	},
	10,
	2
);
foreach ( array( 'added_post_meta', 'updated_post_meta', 'deleted_post_meta' ) as $wpl_hook ) {
	add_action(
		$wpl_hook,
		static function ( $meta_id, $id, $key ) {
			if ( in_array( $key, array( '_wpl_market', '_wpl_group' ), true ) && 'wpl_product' === get_post_type( $id ) ) {
				wpl_bump_catalog();
			}
		},
		10,
		3
	);
}
add_action(
	'set_object_terms',
	static function ( $id ) {
		if ( 'wpl_product' === get_post_type( $id ) ) {
			wpl_bump_catalog();
		}
	}
);
add_action( 'edited_wpl_series', 'wpl_bump_catalog' );
add_action( 'delete_wpl_series', 'wpl_bump_catalog' );
add_action(
	'deleted_term_relationships',
	static function ( $id, $terms, $taxonomy ) {
		if ( 'wpl_series' === $taxonomy && 'wpl_product' === get_post_type( $id ) ) {
			wpl_bump_catalog();
		}
	},
	10,
	3
);
