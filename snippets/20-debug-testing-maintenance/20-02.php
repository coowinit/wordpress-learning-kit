<?php
/**
 * 20-02 · 写入调试日志.
 *
 * @package PracticalCodeLibrary
 */

if ( defined( 'WP_DEBUG' ) && WP_DEBUG && 'development' === wp_get_environment_type() ) {
	add_action(
		'mysite_notification_failed',
		static function ( $id ) {
			error_log( 'Notification failed #' . absint( $id ) );
		}
	);
}
