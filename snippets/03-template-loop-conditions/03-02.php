<?php
/**
 * 03-02 · 自定义 WP_Query 输出 3 篇文章.
 *
 * @package PracticalCodeLibrary
 */

$query = new WP_Query(
	array(
		'post_type'      => 'post',
		'posts_per_page' => 3,
		'post_status'    => 'publish',
	)
);

if ( $query->have_posts() ) :
	while ( $query->have_posts() ) :
		$query->the_post();
		the_title( '<h3>', '</h3>' );
	endwhile;
	wp_reset_postdata();
endif;
