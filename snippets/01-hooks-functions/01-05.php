<?php
/**
 * 01-05 · 自定义 action：给自己的代码留扩展点.
 *
 * @package PracticalCodeLibrary
 */

/**
 * 自定义 action：给自己的代码留扩展点.
 */
function mysite_render_product_card() {
	echo '<article class="product-card">';

	do_action( 'mysite_before_product_card_content' );

	echo '<h3>Product Title</h3>';

	do_action( 'mysite_after_product_card_content' );

	echo '</article>';
}

/**
 * 在产品卡片前输出徽标.
 */
function mysite_add_badge() {
	echo '<span class="badge">New</span>';
}
add_action( 'mysite_before_product_card_content', 'mysite_add_badge' );
