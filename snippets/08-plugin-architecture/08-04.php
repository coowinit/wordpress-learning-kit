<?php
/**
 * 08-04 · 激活和停用 hook.
 *
 * @package PracticalCodeLibrary
 */

/**
 * 激活和停用 hook.
 */
function mysite_toolkit_activate() {
	// 创建默认选项、刷新 rewrite 等.
	update_option( 'mysite_toolkit_version', '1.0.0' );
}
register_activation_hook( __FILE__, 'mysite_toolkit_activate' );

/**
 * 停用插件时释放资源.
 */
function mysite_toolkit_deactivate() {
	// 停用时清理临时计划任务等.
}
register_deactivation_hook( __FILE__, 'mysite_toolkit_deactivate' );
