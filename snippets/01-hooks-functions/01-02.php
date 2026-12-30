<?php
/**
 * 01-02 · Filter：修改文章标题.
 *
 * @package PracticalCodeLibrary
 */

/**
 * Filter：修改文章标题.
 *
 * @param string $title 文章标题.
 * @param int    $post_id 文章编号.
 */
function mysite_add_title_suffix( $title, $post_id ) {
	if ( is_admin() || ! $post_id || 'post' !== get_post_type( $post_id ) || ! in_the_loop() || ! is_main_query() ) {
		return $title;
	}

	return $title . ' | EVODEK';
}
add_filter( 'the_title', 'mysite_add_title_suffix', 10, 2 );
