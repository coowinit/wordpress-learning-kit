<?php
/**
 * 16-04 · REST 权限控制.
 *
 * @package PracticalCodeLibrary
 */

add_action(
	'rest_api_init',
	function () {
		register_rest_route(
			'mysite/v1',
			'/settings',
			array(
				'methods'             => 'POST',
				'callback'            => 'mysite_rest_save_settings',
				'permission_callback' => function () {
					return current_user_can( 'manage_options' );
				},
				'args'                => array(
					'phone' => array(
						'required' => true,
						'type'     => 'string',
					),
				),
			)
		);
	}
);
