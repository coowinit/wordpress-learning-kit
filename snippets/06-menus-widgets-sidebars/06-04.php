<?php
/**
 * 06-04 · 注册页脚小工具区域.
 *
 * @package PracticalCodeLibrary
 */

/**
 * 注册页脚小工具区域.
 */
function mysite_register_sidebars() {
	register_sidebar(
		array(
			'name'          => '页脚区域 1',
			'id'            => 'footer-1',
			'before_widget' => '<section class="footer-widget">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="footer-widget__title">',
			'after_title'   => '</h3>',
		)
	);
}
add_action( 'widgets_init', 'mysite_register_sidebars' );
