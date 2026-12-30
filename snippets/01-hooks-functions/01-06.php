<?php
/**
 * 01-06 · 自定义 filter：让文字可被二次修改.
 *
 * @package PracticalCodeLibrary
 */

/**
 * 自定义 filter：让文字可被二次修改.
 */
function mysite_get_cta_text() {
	$text = 'Learn More';

	return apply_filters( 'mysite_cta_text', $text );
}

/**
 * 自定义 filter：让文字可被二次修改.
 *
 * @param string $text 按钮文案.
 */
function mysite_change_cta_text( $text ) {
	return 'Learn More' === $text ? 'Get a Free Quote' : $text;
}
add_filter( 'mysite_cta_text', 'mysite_change_cta_text' );
