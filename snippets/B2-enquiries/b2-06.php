<?php
/**
 * B2-06 · Outbound CRM webhook.
 *
 * @package WPLBusiness
 */

defined( 'ABSPATH' ) || exit;

/** Enable only with explicit server configuration. */
function wpl_crm_enabled() {
	return defined( 'WPL_CRM_URL' ) && defined( 'WPL_CRM_TOKEN' ) && WPL_CRM_TOKEN && 'https' === wp_parse_url( WPL_CRM_URL, PHP_URL_SCHEME );
}

/**
 * Queue a private lead for delivery.
 *
 * @param int $id Lead ID.
 */
function wpl_queue_lead( $id ) {
	if ( ! wpl_crm_enabled() || ! get_post_meta( $id, '_wpl_crm', true ) || 'wpl_lead' !== get_post_type( $id ) || 'private' !== get_post_status( $id ) || ! get_post_meta( $id, '_wpl_consent', true ) || ! wp_is_uuid( get_post_meta( $id, '_wpl_event', true ) ) ) {
		return;
	}
	update_post_meta( $id, '_wpl_sync', 'queued' );
	update_post_meta( $id, '_wpl_tries', 0 );
	if ( ! wp_next_scheduled( 'wpl_crm_send', array( $id ) ) && ! wp_schedule_single_event( time() + 10, 'wpl_crm_send', array( $id ) ) ) {
		update_post_meta( $id, '_wpl_sync', 'failed' );
		update_post_meta( $id, '_wpl_result', 'schedule' );
	}
}
add_action( 'wpl_recorded', 'wpl_queue_lead' );

/**
 * Deliver the latest snapshot. The receiver upserts by event ID.
 *
 * @param int $id Lead ID.
 */
function wpl_crm_send( $id ) {
	if ( ! wpl_crm_enabled() || ! get_post_meta( $id, '_wpl_crm', true ) || 'wpl_lead' !== get_post_type( $id ) || 'private' !== get_post_status( $id ) || 'queued' !== get_post_meta( $id, '_wpl_sync', true ) ) {
		return;
	}
	$data = array();
	foreach ( array( 'event', 'product', 'intent', 'email', 'details', 'consent', 'stage', 'owner', 'due' ) as $field ) {
		$data[ $field ] = get_post_meta( $id, '_wpl_' . $field, true );
	}
	if ( ! wp_is_uuid( $data['event'] ) || ! $data['consent'] || ! is_email( $data['email'] ) ) {
		update_post_meta( $id, '_wpl_sync', 'blocked' );
		return;
	}
	if ( get_post_meta( $id, '_wpl_analytics', true ) ) {
		foreach ( array( 'first', 'last' ) as $touch ) {
			foreach ( array( 'source', 'medium', 'campaign' ) as $tag ) {
				$key          = $touch . '_utm_' . $tag;
				$data[ $key ] = get_post_meta( $id, '_wpl_' . $key, true );
			}
		}
	}
	$attempt = 1 + (int) get_post_meta( $id, '_wpl_tries', true );
	update_post_meta( $id, '_wpl_tries', $attempt );
	$body     = wp_json_encode( $data );
	$response = wp_safe_remote_post(
		WPL_CRM_URL,
		array(
			'timeout'     => 8,
			'redirection' => 0,
			'body'        => $body,
			'headers'     => array(
				'Content-Type'    => 'application/json',
				'Authorization'   => 'Bearer ' . WPL_CRM_TOKEN,
				'Idempotency-Key' => $data['event'] . '-' . wp_hash( $body ),
			),
		)
	);
	$code     = (int) wp_remote_retrieve_response_code( $response );
	$state    = 'failed';
	if ( $code >= 200 && $code < 300 ) {
		$state = 'accepted';
	} elseif ( $attempt < 3 && ( is_wp_error( $response ) || 429 === $code || $code >= 500 || 408 === $code ) ) {
		if ( wp_schedule_single_event( time() + ( 1 === $attempt ? 300 : 1800 ), 'wpl_crm_send', array( $id ) ) ) {
			$state = 'queued';
		}
	}
	update_post_meta( $id, '_wpl_result', current_time( 'mysql' ) . ' · #' . $attempt . ' · HTTP ' . $code );
	update_post_meta( $id, '_wpl_sync', $state );
}
add_action( 'wpl_crm_send', 'wpl_crm_send' );
