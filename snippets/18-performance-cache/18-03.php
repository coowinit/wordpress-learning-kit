<?php
/**
 * 18-03 · 优化 WP_Query 参数.
 *
 * @package PracticalCodeLibrary
 */

$q = new WP_Query(
	array(
		'post_type'              => 'post',
		'posts_per_page'         => 6,
		'no_found_rows'          => true,
		'ignore_sticky_posts'    => true,
		'update_post_meta_cache' => false,
		'update_post_term_cache' => false,
	)
);
