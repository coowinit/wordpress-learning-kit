<?php
/**
 * 12-05 · Settings API 保存 option.
 *
 * @package PracticalCodeLibrary
 */

/**
 * Settings API 保存 option.
 */
function mysite_register_options() {
	register_setting(
		'mysite_options',
		'mysite_phone',
		array(
			'type'              => 'string',
			'sanitize_callback' => 'sanitize_text_field',
			'default'           => '',
		)
	);
}
add_action( 'admin_init', 'mysite_register_options' );
