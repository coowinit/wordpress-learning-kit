<?php
/**
 * My Site Toolkit.
 *
 * @package PracticalCodeLibrary
 *
 * Plugin Name: My Site Toolkit
 * Description: 网站自定义功能集合。
 * Version: 1.0.0
 * Author: Your Name
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'init', 'mysite_toolkit_init' );

/**
 * 最小插件文件.
 */
function mysite_toolkit_init() {
	// 插件功能入口.
}
