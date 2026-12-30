<?php
/**
 * 10-01 · 添加区块编辑器主题支持.
 *
 * @package PracticalCodeLibrary
 */

/**
 * 添加区块编辑器主题支持.
 */
function mysite_block_editor_setup() {
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_editor_style( 'assets/css/editor-style.css' );
}
add_action( 'after_setup_theme', 'mysite_block_editor_setup' );
