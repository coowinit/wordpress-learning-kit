<?php
/**
 * 14-06 · $wpdb prepare 查询.
 *
 * @package PracticalCodeLibrary
 */

global $wpdb;

$email = 'customer@example.com';

$user    = get_user_by( 'email', $email );
$user_id = $user ? $user->ID : 0;

// 仅演示占位符，查询字符串不执行、不输出.
$example_sql = $wpdb->prepare(
	"SELECT ID FROM {$wpdb->users} WHERE user_email = %s",
	$email
);
