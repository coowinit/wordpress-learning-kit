<?php
/**
 * 06-02 · 输出主导航菜单.
 *
 * @package PracticalCodeLibrary
 */

wp_nav_menu(
	array(
		'theme_location'  => 'primary',
		'container'       => 'nav',
		'container_class' => 'site-nav',
		'menu_class'      => 'site-nav__list',
		'fallback_cb'     => false,
	)
);
