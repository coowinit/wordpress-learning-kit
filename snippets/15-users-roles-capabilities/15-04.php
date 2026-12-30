<?php
/**
 * 15-04 · 限制无文章编辑权限的用户进入后台.
 *
 * @package PracticalCodeLibrary
 */

/**
 * 限制无文章编辑权限的用户进入后台.
 */
function mysite_redirect_non_admins() {
	global $pagenow;
	if ( 'admin-post.php' === $pagenow ) {
		return;
	}
	if ( is_admin() && ! current_user_can( 'edit_posts' ) && ! wp_doing_ajax() ) {
		wp_safe_redirect( home_url() );
		exit;
	}
}
add_action( 'admin_init', 'mysite_redirect_non_admins' );
