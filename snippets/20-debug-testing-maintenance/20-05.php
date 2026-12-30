<?php
/**
 * 20-05 · 停用插件时清理计划任务.
 *
 * @package PracticalCodeLibrary
 */

/**
 * 停用插件时清理计划任务.
 */
function mysite_clear_scheduled_tasks() {
	wp_clear_scheduled_hook( 'mysite_daily_cleanup' );
}
register_deactivation_hook( __FILE__, 'mysite_clear_scheduled_tasks' );
