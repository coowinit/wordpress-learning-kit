<?php
/**
 * 10-02 · 注册区块样式.
 *
 * @package PracticalCodeLibrary
 */

/**
 * 注册区块样式.
 */
function mysite_register_block_styles() {
	register_block_style(
		'core/button',
		array(
			'name'  => 'outline-dark',
			'label' => '深色描边按钮',
		)
	);
}
add_action( 'init', 'mysite_register_block_styles' );
