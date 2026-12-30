<?php
/**
 * 02-01 · 主题初始化：标题、特色图、菜单.
 *
 * @package PracticalCodeLibrary
 */

/**
 * 主题初始化：标题、特色图、菜单.
 */
function mysite_theme_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );

	register_nav_menus(
		array(
			'primary' => '主导航',
			'footer'  => '页脚导航',
		)
	);
}
add_action( 'after_setup_theme', 'mysite_theme_setup' );
