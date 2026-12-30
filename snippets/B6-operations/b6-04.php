<?php
/**
 * B6-04 · operations.
 *
 * @package WPLBusiness
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'admin_notices',
	static function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$screen = get_current_screen();
		if ( ! $screen || 'dashboard' !== $screen->id ) {
			return;
		}
		$review = get_option( 'wpl_review', array() );
		if ( empty( $review['at'] ) || time() - $review['at'] > 2 * DAY_IN_SECONDS ) {
			echo '<div class="notice notice-warning"><p>企业站巡检尚未完成或已过期，请核对 WP-Cron。</p></div>';
			return;
		}
		printf(
			'<div class="notice notice-info"><p>巡检 %s · 邮件通知待核查 %d 条 · <a href="%s">查看企业询盘</a></p></div>',
			esc_html( wp_date( 'Y-m-d H:i', $review['at'] ) ),
			absint( $review['unconfirmed'] ),
			esc_url( admin_url( 'edit.php?post_type=wpl_lead' ) )
		);
	}
);
