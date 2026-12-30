<?php
/**
 * 14-07 · 将文章移至回收站.
 *
 * @package PracticalCodeLibrary
 */

/**
 * 将文章移至回收站.
 */
function mysite_trash_item() {
	$id = isset( $_POST['item_id'] ) && is_string( $_POST['item_id'] )
		? filter_var( wp_unslash( $_POST['item_id'] ), FILTER_VALIDATE_INT ) : 0;
	if ( 'POST' !== sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ?? '' ) ) || $id < 1
		|| 'post' !== get_post_type( $id ) || ! current_user_can( 'delete_post', $id ) ) {
		wp_die( '无权操作。', '', array( 'response' => 403 ) );
	}
	check_admin_referer( 'mysite_trash_' . $id );
	if ( ! EMPTY_TRASH_DAYS || 'trash' === get_post_status( $id ) || ! wp_trash_post( $id ) ) {
		wp_die( '未移至回收站，请检查站点设置。' );
	}
	wp_safe_redirect( admin_url( 'edit.php' ) );
	exit;
}
add_action( 'admin_post_mysite_trash', 'mysite_trash_item' );
