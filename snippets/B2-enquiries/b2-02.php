<?php
/**
 * B2-02 · enquiries.
 *
 * @package WPLBusiness
 */

defined( 'ABSPATH' ) || exit;

$wpl_submit = static function () {
	$id = isset( $_POST['product'] ) && is_string( $_POST['product'] ) ? absint( $_POST['product'] ) : 0;
	check_ajax_referer( 'wpl_lead_' . $id, 'proof' );
	$email   = isset( $_POST['email'] ) && is_string( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$intent  = isset( $_POST['intent'] ) && is_string( $_POST['intent'] ) ? sanitize_key( wp_unslash( $_POST['intent'] ) ) : '';
	$details = isset( $_POST['details'] ) && is_string( $_POST['details'] ) ? sanitize_textarea_field( wp_unslash( $_POST['details'] ) ) : '';
	if ( ! $id || 'wpl_product' !== get_post_type( $id ) || 'publish' !== get_post_status( $id ) || get_post_field( 'post_password', $id )
		|| ! empty( $_POST['extra_site'] ) || ! isset( $_POST['agree'] ) || 'yes' !== $_POST['agree']
		|| ! is_email( $email ) || ! filter_var( wp_unslash( $_POST['email'] ), FILTER_VALIDATE_EMAIL )
		|| strlen( $email ) > 254 || '' === $details || strlen( $details ) > 8000
		|| ! in_array( $intent, array( 'quote', 'sample', 'dealer' ), true ) ) {
		wp_send_json_error( 'Please check your details.', 400 );
	}
	$key = 'wpl_once_' . wp_hash( wp_json_encode( array( $id, strtolower( $email ), $intent, $details ) ) );
	if ( get_transient( $key ) ) {
		wp_send_json_error( 'Already received. Please wait.', 409 );
	}
	$lock = 'guard_' . $key;
	if ( ! add_option( $lock, 'busy', '', false ) ) {
		wp_send_json_error( 'Request in progress.', 409 );
	}
	$duplicate = get_transient( $key );
	try {
		if ( ! $duplicate ) {
			$result = wpl_record_lead( $id, $email, $intent, $details, $key, wpl_attribution( $_POST ) );
		}
	} finally {
		delete_option( $lock );
	}
	if ( $duplicate ) {
		wp_send_json_error( 'Already received. Please wait.', 409 );
	}
	if ( is_wp_error( $result ) ) {
		wp_send_json_error( 'Unable to save. Try again later.', 503 );
	}
	wp_send_json_success(
		array(
			'event_id' => get_post_meta( $result, '_wpl_event', true ),
			'product'  => $id,
			'intent'   => $intent,
		)
	);
};
add_action( 'wp_ajax_wpl_enquire', $wpl_submit );
add_action( 'wp_ajax_nopriv_wpl_enquire', $wpl_submit );
