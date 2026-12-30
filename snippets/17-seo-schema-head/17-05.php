<?php
/**
 * 17-05 · 修改文档标题 parts.
 *
 * @package PracticalCodeLibrary
 */

/**
 * 修改文档标题 parts.
 *
 * @param array $title 页面标题各部分.
 */
function mysite_document_title_parts( $title ) {
	if ( is_front_page() ) {
		$title['tagline'] = 'Premium Outdoor Building Materials';
	}

	return $title;
}
add_filter( 'document_title_parts', 'mysite_document_title_parts' );
