<?php
/**
 * 13-05 · 设置 HTML 邮件内容类型.
 *
 * @package PracticalCodeLibrary
 */

/**
 * 设置 HTML 邮件内容类型.
 *
 * @param string $recipient 收件地址.
 * @param string $message 留言.
 */
function mysite_send_html_notification( $recipient, $message ) {
	if ( ! is_email( $recipient ) ) {
		return false;
	}
	$body = '<h1>New Submission</h1><p>' . esc_html( $message ) . '</p>';
	return wp_mail(
		$recipient,
		'HTML Email',
		$body,
		array(
			'Content-Type: text/html; charset=UTF-8',
		)
	);
}
