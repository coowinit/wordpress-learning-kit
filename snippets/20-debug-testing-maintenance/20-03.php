<?php
/**
 * 20-03 · 处理 WP_Error.
 *
 * @package PracticalCodeLibrary
 */

$response = wp_remote_get( 'https://example.com/api' );

if ( is_wp_error( $response ) ) {
	do_action( 'mysite_api_failure', 'demo', 'connection', 0 );
	return;
}
$mysite_http_status = wp_remote_retrieve_response_code( $response );
if ( $mysite_http_status < 200 || $mysite_http_status >= 300 ) {
	$category = $mysite_http_status >= 500 ? 'server' : 'unexpected';
	if ( 429 === $mysite_http_status ) {
		$category = 'rate_limit';
	} elseif ( $mysite_http_status >= 400 && $mysite_http_status < 500 ) {
		$category = 'client';
	}
	do_action( 'mysite_api_failure', 'demo', $category, $mysite_http_status );
	return;
}

$body = wp_remote_retrieve_body( $response );
