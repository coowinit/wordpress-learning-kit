<?php
/**
 * B4-06 · Consent and attribution.
 *
 * @package WPLBusiness
 */

defined( 'ABSPATH' ) || exit;

/**
 * Keep only permitted campaign codes after explicit opt-in.
 *
 * @param array $input Untrusted request.
 */
function wpl_attribution( $input ) {
	$values = array(
		'utm_source'   => array( 'google', 'facebook', 'instagram', 'linkedin' ),
		'utm_medium'   => array( 'cpc', 'paid_social', 'organic' ),
		'utm_campaign' => array( 'decking', 'fencing', 'cladding', 'dealer' ),
	);
	$result = array();
	foreach ( array( 'analytics', 'ads', 'crm' ) as $purpose ) {
		if ( 'yes' === ( $input[ $purpose ] ?? '' ) ) {
			$result[ '_wpl_' . $purpose ] = current_time( 'mysql', true );
		}
	}
	if ( isset( $result['_wpl_analytics'] ) ) {
		foreach ( array( 'first', 'last' ) as $touch ) {
			foreach ( $values as $key => $allow ) {
				$field = $touch . '_' . $key;
				if ( in_array( $input[ $field ] ?? null, $allow, true ) ) {
					$result[ '_wpl_' . $field ] = $input[ $field ];
				}
			}
		}
	}
	return $result;
}

/**
 * Build a readable first/last pair.
 *
 * @param int $id Lead ID.
 */
function wpl_sources( $id ) {
	$pairs = array();
	foreach ( array( 'first', 'last' ) as $touch ) {
		$tags = array();
		foreach ( array( 'source', 'medium', 'campaign' ) as $part ) {
			$value  = get_post_meta( $id, '_wpl_' . $touch . '_utm_' . $part, true );
			$tags[] = $value ? $value : '—';
		}
		$pairs[] = implode( ' / ', $tags );
	}
	return implode( ' → ', $pairs );
}
