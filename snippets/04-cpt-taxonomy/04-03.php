<?php
/**
 * 04-03 · 查询 CPT 列表.
 *
 * @package PracticalCodeLibrary
 */

$projects = new WP_Query(
	array(
		'post_type'      => 'project',
		'posts_per_page' => 6,
	)
);

if ( $projects->have_posts() ) {
	while ( $projects->have_posts() ) {
		$projects->the_post();
		the_title( '<h3>', '</h3>' );
	}
	wp_reset_postdata();
}
