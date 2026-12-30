<?php
/**
 * B6-03 · operations.
 *
 * @package WPLBusiness
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	static function () {
		if ( ! wp_next_scheduled( 'wpl_daily_review' ) ) {
			wp_schedule_event( time() + MINUTE_IN_SECONDS, 'daily', 'wpl_daily_review' );
		}
	}
);
add_action(
	'wpl_daily_review',
	static function () {
		$leads = new WP_Query(
			array(
				'post_type'      => 'wpl_lead',
				'post_status'    => 'private',
				'fields'         => 'ids',
				'posts_per_page' => 1,
				'meta_query'     => array(
					array(
						'key'     => '_wpl_mail',
						'value'   => array( 'failed', 'pending' ),
						'compare' => 'IN',
					),
				),
			)
		);
		update_option(
			'wpl_review',
			array(
				'at'          => time(),
				'unconfirmed' => (int) $leads->found_posts,
			),
			false
		);
	}
);
