<?php
/**
 * Plugin Name: WPL Business Lab
 * Description: V2.3.0 企业站教学示例。仅在独立测试站启用。
 * Version: 2.3.0
 * Requires PHP: 8.1
 *
 * @package WPLBusiness
 */

defined( 'ABSPATH' ) || exit;

// @modules

register_activation_hook(
	__FILE__,
	static function () {
		update_option( 'wpl_flush_pending', 1, false );
	}
);
add_action(
	'init',
	static function () {
		if ( get_option( 'wpl_flush_pending' ) ) {
			flush_rewrite_rules( false );
			delete_option( 'wpl_flush_pending' );
		}
	},
	99
);
register_deactivation_hook(
	__FILE__,
	static function () {
		wp_unschedule_hook( 'wpl_crm_send' );
		wp_clear_scheduled_hook( 'wpl_daily_review' );
		delete_option( 'wpl_flush_pending' );
		delete_option( 'wpl_review' );
		delete_option( 'wpl_revision' );
		unregister_taxonomy( 'wpl_series' );
		unregister_post_type( 'wpl_product' );
		flush_rewrite_rules( false );
	}
);
