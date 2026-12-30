<?php
/**
 * 01-03 · Hook 优先级：控制执行顺序.
 *
 * @package PracticalCodeLibrary
 */

/**
 * Hook 优先级：控制执行顺序.
 */
function mysite_early_task() {
	// 更早执行.
}
add_action( 'wp_enqueue_scripts', 'mysite_early_task', 5 );

/**
 * Hook 优先级：控制执行顺序.
 */
function mysite_late_task() {
	// 更晚执行.
}
add_action( 'wp_enqueue_scripts', 'mysite_late_task', 30 );
