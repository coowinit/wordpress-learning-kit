<?php
/**
 * 05-03 · 用 wp_get_attachment_image 输出图片.
 *
 * @package PracticalCodeLibrary
 */

$image_id = get_post_thumbnail_id();

if ( $image_id ) {
	echo wp_get_attachment_image(
		$image_id,
		'hero-banner',
		false,
		array( 'class' => 'hero__image' )
	);
}
