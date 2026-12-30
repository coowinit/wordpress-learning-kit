<?php
/**
 * 11-02 · 给 Elementor 页面使用短代码.
 *
 * @package PracticalCodeLibrary
 */

/**
 * 给 Elementor 页面使用短代码.
 */
function mysite_quote_box_shortcode() {
	return '<div class="quote-box"><h3>Request a Quote</h3><p>Contact our team for project pricing.</p></div>';
}
add_shortcode( 'mysite_quote_box', 'mysite_quote_box_shortcode' );

// Elementor 的 Shortcode 小工具中使用下方短代码.
// [mysite_quote_box].
