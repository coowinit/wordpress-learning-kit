<?php
/**
 * 08-05 · uninstall.php 清理数据.
 *
 * @package PracticalCodeLibrary
 */

// uninstall.php.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'mysite_toolkit_version' );
