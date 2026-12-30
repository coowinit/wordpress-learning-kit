<?php
/**
 * 04-04 · 按自定义分类法查询 CPT.
 *
 * @package PracticalCodeLibrary
 */

$decking_projects = new WP_Query(
	array(
		'post_type'      => 'project',
		'posts_per_page' => 12,
		'no_found_rows'  => true,
		'tax_query'      => array(
			array(
				'taxonomy' => 'project_type',
				'field'    => 'slug',
				'terms'    => 'decking',
			),
		),
	)
);
