<?php
/**
 * 14-01 · 权限检查.
 *
 * @package PracticalCodeLibrary
 */

if ( ! current_user_can( 'manage_options' ) ) {
	wp_die( 'You do not have permission.' );
}
