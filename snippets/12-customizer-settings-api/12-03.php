<?php
/**
 * 12-03 · 添加颜色设置.
 *
 * @package PracticalCodeLibrary
 */

/**
 * 添加颜色设置.
 *
 * @param WP_Customize_Manager $wp_customize 定制器实例.
 */
function mysite_customize_color( $wp_customize ) {
	$wp_customize->add_setting(
		'mysite_brand_color',
		array(
			'default'           => '#1e3a8a',
			'sanitize_callback' => 'sanitize_hex_color',
		)
	);

	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mysite_brand_color',
			array(
				'label'   => '品牌颜色',
				'section' => 'colors',
			)
		)
	);
}
add_action( 'customize_register', 'mysite_customize_color' );
