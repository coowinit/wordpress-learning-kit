<?php
/**
 * 06-01 · 注册多个菜单位置.
 *
 * @package PracticalCodeLibrary
 */

/**
 * 注册多个菜单位置.
 */
function mysite_register_menus() {
	register_nav_menus(
		array(
			'primary' => '主导航',
			'mobile'  => '移动端导航',
			'footer'  => '页脚导航',
		)
	);
}
add_action( 'after_setup_theme', 'mysite_register_menus' );
