<?php
/**
 * 10-04 · 限制可用区块.
 *
 * @package PracticalCodeLibrary
 */

/**
 * 限制可用区块.
 *
 * @param bool|array              $allowed_blocks 原区块范围.
 * @param WP_Block_Editor_Context $editor_context 编辑器上下文.
 */
function mysite_allowed_blocks( $allowed_blocks, $editor_context ) {
	if ( false === $allowed_blocks || 'core/edit-post' !== $editor_context->name || empty( $editor_context->post ) || 'post' !== $editor_context->post->post_type ) {
		return $allowed_blocks;
	}
	$types = array(
		'core/button',
		'core/column',
		'core/paragraph',
		'core/heading',
		'core/image',
		'core/buttons',
		'core/columns',
	);
	return true === $allowed_blocks ? $types : array_values( array_intersect( $allowed_blocks, $types ) );
}
add_filter( 'allowed_block_types_all', 'mysite_allowed_blocks', 10, 2 );
