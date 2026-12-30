<?php
/**
 * 20-04 · 注册计划任务.
 *
 * @package PracticalCodeLibrary
 */

/**
 * 注册计划任务.
 */
function mysite_schedule_daily_task() {
	if ( ! wp_next_scheduled( 'mysite_daily_cleanup' ) ) {
		wp_schedule_event( time(), 'daily', 'mysite_daily_cleanup' );
	}
}
add_action( 'wp', 'mysite_schedule_daily_task' );

/**
 * 每日任务回调入口.
 */
function mysite_daily_cleanup_callback() {
	// 每日清理逻辑.
}
add_action( 'mysite_daily_cleanup', 'mysite_daily_cleanup_callback' );
