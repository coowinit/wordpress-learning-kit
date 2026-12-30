<?php
/**
 * 18-06 · 调整 Heartbeat 频率.
 *
 * @package PracticalCodeLibrary
 */

/**
 * 调整 Heartbeat 频率.
 *
 * @param array $settings 当前设置.
 */
function mysite_heartbeat_settings( $settings ) {
	$settings['interval'] = 60;
	return $settings;
}
add_filter( 'heartbeat_settings', 'mysite_heartbeat_settings' );
