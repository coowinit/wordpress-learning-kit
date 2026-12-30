<?php
/**
 * 16-03 · 注册 REST API 路由.
 *
 * @package PracticalCodeLibrary
 */

/**
 * 注册 REST API 路由.
 */
function mysite_register_rest_routes() {
	register_rest_route(
		'mysite/v1',
		'/products',
		array(
			'methods'             => 'GET',
			'callback'            => 'mysite_rest_get_products',
			'permission_callback' => '__return_true',
		)
	);
}
add_action( 'rest_api_init', 'mysite_register_rest_routes' );

/**
 * 返回示例产品列表.
 */
function mysite_rest_get_products() {
	return rest_ensure_response(
		array(
			'items' => array(
				array( 'title' => 'Product 01' ),
			),
		)
	);
}
