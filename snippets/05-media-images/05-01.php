<?php
/**
 * 05-01 · 启用特色图和自定义图片尺寸.
 *
 * @package PracticalCodeLibrary
 */

/**
 * 启用特色图和自定义图片尺寸.
 */
function mysite_image_setup() {
	add_theme_support( 'post-thumbnails' );
	add_image_size( 'hero-banner', 1600, 700, true );
	add_image_size( 'product-card', 600, 420, true );
}
add_action( 'after_setup_theme', 'mysite_image_setup' );
