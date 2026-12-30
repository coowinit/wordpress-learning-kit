<?php
/**
 * 04-05 · 启用/停用插件时刷新 rewrite.
 *
 * @package PracticalCodeLibrary
 */

/**
 * 启用/停用插件时刷新 rewrite.
 */
function mysite_project_plugin_activate() {
	mysite_register_project_cpt();
	mysite_register_project_taxonomy();
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'mysite_project_plugin_activate' );

/**
 * 停用插件时释放资源.
 */
function mysite_project_plugin_deactivate() {
	unregister_taxonomy( 'project_type' );
	unregister_post_type( 'project' );
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'mysite_project_plugin_deactivate' );
