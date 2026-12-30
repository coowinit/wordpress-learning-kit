<?php
/**
 * 06-03 · 给菜单项添加自定义 class.
 *
 * @package PracticalCodeLibrary
 */

/**
 * 给菜单项添加自定义 class.
 *
 * @param array    $classes 样式类.
 * @param WP_Post  $item 菜单项.
 * @param stdClass $args 菜单参数.
 */
function mysite_nav_menu_css_class( $classes, $item, $args ) {
	if ( isset( $args->theme_location ) && 'primary' === $args->theme_location ) {
		$classes[] = 'primary-menu__item';
	}

	return $classes;
}
add_filter( 'nav_menu_css_class', 'mysite_nav_menu_css_class', 10, 3 );
