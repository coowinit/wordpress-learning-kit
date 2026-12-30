<?php
/**
 * 05-04 · 获取图片 Alt 文本.
 *
 * @package PracticalCodeLibrary
 */

$image_id = get_post_thumbnail_id();
if ( ! $image_id ) {
	return;
}
$alt = get_post_meta( $image_id, '_wp_attachment_image_alt', true );

echo '<img src="' . esc_url( get_the_post_thumbnail_url( null, 'large' ) ) . '" alt="' . esc_attr( $alt ) . '">';
