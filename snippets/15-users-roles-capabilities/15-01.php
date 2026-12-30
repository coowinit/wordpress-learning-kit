<?php
/**
 * 15-01 · 创建自定义角色.
 *
 * @package PracticalCodeLibrary
 */

/**
 * 创建自定义角色.
 */
function mysite_add_sales_role() {
	add_role(
		'sales_manager',
		'Sales Manager',
		array(
			'read'         => true,
			'edit_posts'   => true,
			'upload_files' => true,
		)
	);
}
register_activation_hook( __FILE__, 'mysite_add_sales_role' );
