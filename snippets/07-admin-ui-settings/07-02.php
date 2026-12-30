<?php
/**
 * 07-02 · 注册设置项.
 *
 * @package PracticalCodeLibrary
 */

/**
 * 注册设置项.
 */
function mysite_register_settings() {
	register_setting(
		'mysite_settings_group',
		'mysite_phone',
		array(
			'type'              => 'string',
			'sanitize_callback' => 'sanitize_text_field',
			'default'           => '',
		)
	);
}
add_action( 'admin_init', 'mysite_register_settings' );
