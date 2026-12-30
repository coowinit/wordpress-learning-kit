<?php
/**
 * 20-06 · 维护模式短路输出.
 *
 * @package PracticalCodeLibrary
 */

/**
 * 维护模式短路输出.
 */
function mysite_simple_maintenance_mode() {
	if ( current_user_can( 'manage_options' ) ) {
		return;
	}

	if ( get_option( 'mysite_maintenance_mode' ) ) {
		wp_die( '网站维护中，请稍后访问。', 'Maintenance', array( 'response' => 503 ) );
	}
}
add_action( 'template_redirect', 'mysite_simple_maintenance_mode' );
