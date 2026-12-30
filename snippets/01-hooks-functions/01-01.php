<?php
/**
 * 01-01 · Action：在 init 阶段注册逻辑.
 *
 * @package PracticalCodeLibrary
 */

/**
 * Action：在 init 阶段注册逻辑.
 */
function mysite_register_features() {
	// 适合注册 CPT、taxonomy、rewrite 等.
}
add_action( 'init', 'mysite_register_features' );
