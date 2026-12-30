<?php
/**
 * 18-02 · 保存文章时清理缓存.
 *
 * @package PracticalCodeLibrary
 */

/**
 * 保存文章时清理缓存.
 */
function mysite_clear_featured_posts_cache() {
	update_option( 'mysite_featured_rev', wp_generate_uuid4(), false );
}
add_action( 'save_post_post', 'mysite_clear_featured_posts_cache' );
foreach ( array( 'added_post_meta', 'updated_post_meta', 'deleted_post_meta' ) as $mysite_hook ) {
	add_action(
		$mysite_hook,
		static function ( $meta_id, $id, $key ) {
			if ( '_featured' === $key && 'post' === get_post_type( $id ) ) {
				mysite_clear_featured_posts_cache();
			}
		},
		10,
		3
	);
}
add_action(
	'deleted_post',
	static function ( $id, $post ) {
		if ( 'post' === $post->post_type ) {
			mysite_clear_featured_posts_cache();
		}
	},
	10,
	2
);
