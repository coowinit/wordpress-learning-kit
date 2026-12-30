<?php
/**
 * 12-01 · 添加 Customizer 文本设置.
 *
 * @package PracticalCodeLibrary
 */

/**
 * 添加 Customizer 文本设置.
 *
 * @param WP_Customize_Manager $wp_customize 定制器实例.
 */
function mysite_customize_register( $wp_customize ) {
	$wp_customize->add_setting(
		'mysite_footer_text',
		array(
			'default'           => '© My Website',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);

	$wp_customize->add_control(
		'mysite_footer_text',
		array(
			'label'   => '页脚版权文字',
			'section' => 'title_tagline',
			'type'    => 'text',
		)
	);
}
add_action( 'customize_register', 'mysite_customize_register' );
