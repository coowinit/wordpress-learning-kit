<?php
/**
 * 03-06 · 模板中安全输出自定义字段.
 *
 * @package PracticalCodeLibrary
 */

$subtitle = get_post_meta( get_the_ID(), '_subtitle', true );

if ( $subtitle ) {
	echo '<p class="subtitle">' . esc_html( $subtitle ) . '</p>';
}
