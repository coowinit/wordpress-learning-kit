<?php
/**
 * 06-06 · 根据页面显示不同菜单.
 *
 * @package PracticalCodeLibrary
 */

$location = is_front_page() ? 'primary' : 'mobile';

wp_nav_menu(
	array(
		'theme_location' => $location,
		'container'      => 'nav',
	)
);
