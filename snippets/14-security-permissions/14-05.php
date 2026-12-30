<?php
/**
 * 14-05 · 验证白名单参数.
 *
 * @package PracticalCodeLibrary
 */

$allowed_orderby = array( 'date', 'title', 'menu_order' );
// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Public read-only sort selector, strict allowlist below.
$mysite_orderby = isset( $_GET['orderby'] ) && is_string( $_GET['orderby'] ) ? sanitize_key( wp_unslash( $_GET['orderby'] ) ) : 'date';

if ( ! in_array( $mysite_orderby, $allowed_orderby, true ) ) {
	$mysite_orderby = 'date';
}
