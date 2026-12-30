<?php
/**
 * 03-03 · 按分类 slug 查询文章.
 *
 * @package PracticalCodeLibrary
 */

$news = new WP_Query(
	array(
		'category_name'  => 'company-news',
		'posts_per_page' => 6,
	)
);
