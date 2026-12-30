<?php
/**
 * 13-06 · 邮件头 Reply-To.
 *
 * @package PracticalCodeLibrary
 */

/**
 * 邮件头 Reply-To.
 *
 * @param string $reply_to 回复地址.
 * @param string $message 留言.
 */
function mysite_send_quote_notification( $reply_to, $message ) {
	if ( ! is_string( $reply_to ) || preg_match( '/[\\r\\n]/', $reply_to ) || ! is_email( $reply_to ) ) {
		return false;
	}
	$headers = array(
		'Content-Type: text/plain; charset=UTF-8',
		'Reply-To: ' . $reply_to,
	);
	return wp_mail( get_option( 'admin_email' ), 'New Quote Request', $message, $headers );
}
