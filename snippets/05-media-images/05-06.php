<?php
/**
 * 05-06 · 允许上传 SVG 示例.
 *
 * @package PracticalCodeLibrary
 */

/**
 * 允许上传 SVG 示例.
 *
 * @param array $mimes 扩展名映射.
 */
function mysite_allow_svg_uploads( $mimes ) {
	if ( current_user_can( 'manage_options' ) ) {
		$mimes['svg'] = 'image/svg+xml';
	}

	return $mimes;
}
add_filter( 'upload_mimes', 'mysite_allow_svg_uploads' );
