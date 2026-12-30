<?php
/**
 * 05-05 · 限制上传文件大小提示.
 *
 * @package PracticalCodeLibrary
 */

/**
 * 限制上传文件大小提示.
 */
function mysite_upload_size_notice() {
	$screen = get_current_screen();

	if ( 'upload' === $screen->id ) {
		echo '<div class="notice notice-info"><p>建议上传前压缩图片，避免超过 300KB。</p></div>';
	}
}
add_action( 'admin_notices', 'mysite_upload_size_notice' );
