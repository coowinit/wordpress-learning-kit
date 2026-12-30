<?php
/**
 * B6-01 · operations.
 *
 * @package WPLBusiness
 */

defined( 'ABSPATH' ) || exit;

add_filter(
	'wpl_catalog_ids',
	static function ( $existing, $query ) {
		if ( null !== $existing || is_user_logged_in() || ! apply_filters( 'wpl_public_cache', true ) ) {
			return $existing;
		}
		$scope = array( get_current_blog_id(), determine_locale(), get_option( 'wpl_revision', 'initial' ), apply_filters( 'wpl_cache_context', '' ), $query );
		$key   = 'wpl_ids_' . md5( wp_json_encode( $scope ) );
		$ids   = get_transient( $key );
		if ( false === $ids ) {
			$ids = get_posts( $query );
			set_transient( $key, $ids, min( HOUR_IN_SECONDS, max( 30, (int) apply_filters( 'wpl_catalog_ttl', 10 * MINUTE_IN_SECONDS ) ) ) );
		}
		return $ids;
	},
	10,
	2
);
