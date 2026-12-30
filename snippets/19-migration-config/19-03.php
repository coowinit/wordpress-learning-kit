<?php
/**
 * 19-03 · 环境类型.
 *
 * @package PracticalCodeLibrary
 */

define( 'WP_ENVIRONMENT_TYPE', 'development' ); // local, development, staging, production.

if ( in_array( WP_ENVIRONMENT_TYPE, array( 'local', 'development', 'staging' ), true ) ) {
	define( 'WP_DEBUG', true );
	define( 'WP_DEBUG_LOG', true );
	define( 'WP_DEBUG_DISPLAY', false );
}
