<?php
/**
 * 04-06 · 给 CPT 后台列表增加缩略图列.
 *
 * @package PracticalCodeLibrary
 */

/**
 * 给 CPT 后台列表增加缩略图列.
 *
 * @param array $columns 列定义.
 */
function mysite_project_columns( $columns ) {
	$columns['thumbnail'] = '缩略图';
	return $columns;
}
add_filter( 'manage_project_posts_columns', 'mysite_project_columns' );

/**
 * 输出项目缩略图单元格.
 *
 * @param string $column 列名.
 * @param int    $post_id 文章编号.
 */
function mysite_project_column_content( $column, $post_id ) {
	if ( 'thumbnail' === $column ) {
		echo get_the_post_thumbnail( $post_id, array( 80, 80 ) );
	}
}
add_action( 'manage_project_posts_custom_column', 'mysite_project_column_content', 10, 2 );
