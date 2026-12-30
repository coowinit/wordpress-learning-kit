<?php
/**
 * 10-03 · 注册区块 Pattern.
 *
 * @package PracticalCodeLibrary
 */

/**
 * 注册区块 Pattern.
 */
function mysite_register_patterns() {
	register_block_pattern(
		'mysite/hero-simple',
		array(
			'title'       => 'Simple Hero',
			'description' => '一个简单的首页 Hero 区块组合。',
			'content'     => '<!-- wp:heading --><h2>Build Better Outdoor Spaces</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Premium WPC products for modern projects.</p><!-- /wp:paragraph -->',
		)
	);
}
add_action( 'init', 'mysite_register_patterns' );
