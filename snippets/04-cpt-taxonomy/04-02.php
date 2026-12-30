<?php
/**
 * 04-02 · 给 CPT 注册分类法.
 *
 * @package PracticalCodeLibrary
 */

/**
 * 给 CPT 注册分类法.
 */
function mysite_register_project_taxonomy() {
	register_taxonomy(
		'project_type',
		array( 'project' ),
		array(
			'labels'       => array(
				'name' => 'Project Types',
			),
			'public'       => true,
			'hierarchical' => true,
			'show_in_rest' => true,
			'rewrite'      => array( 'slug' => 'project-type' ),
		)
	);
}
add_action( 'init', 'mysite_register_project_taxonomy' );
