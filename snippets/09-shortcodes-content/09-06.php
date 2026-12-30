<?php
/**
 * 09-06 · 判断短代码是否已存在.
 *
 * @package PracticalCodeLibrary
 */

if ( ! shortcode_exists( 'mysite_button' ) ) {
	add_shortcode( 'mysite_button', 'mysite_button_shortcode' );
}
