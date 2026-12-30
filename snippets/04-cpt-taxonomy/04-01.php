<?php
/**
 * 04-01 · 注册 Projects 自定义文章类型.
 *
 * @package PracticalCodeLibrary
 */

/**
 * 注册 Projects 自定义文章类型.
 */
function mysite_register_project_cpt() {
	register_post_type(
		'project',
		array(
			'labels'       => array(
				'name'          => 'Projects',
				'singular_name' => 'Project',
			),
			'public'       => true,
			'has_archive'  => true,
			'menu_icon'    => 'dashicons-portfolio',
			'show_in_rest' => true,
			'rewrite'      => array( 'slug' => 'projects' ),
			'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
		)
	);
}
add_action( 'init', 'mysite_register_project_cpt' );
