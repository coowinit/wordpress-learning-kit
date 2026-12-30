<?php
/**
 * 18-01 · Transient 缓存查询结果.
 *
 * @package PracticalCodeLibrary
 */

/** Cache per locale and revision. */
function mysite_featured_key() {
	return 'mysite_featured_' . get_locale() . '_' . get_option( 'mysite_featured_rev', '0' );
}

/**
 * Transient 缓存查询结果.
 */
function mysite_get_featured_posts_cached() {
	$cached = get_transient( mysite_featured_key() );

	if ( false !== $cached ) {
		return $cached;
	}

	$posts = get_posts(
		array(
			'posts_per_page'   => 5,
			'suppress_filters' => false,
			'has_password'     => false,
			'meta_key'         => '_featured',
			'meta_value'       => '1',
		)
	);

	set_transient( mysite_featured_key(), $posts, HOUR_IN_SECONDS );

	return $posts;
}
