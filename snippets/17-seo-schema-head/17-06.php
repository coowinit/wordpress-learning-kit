<?php
/**
 * 17-06 · 简单面包屑输出.
 *
 * @package PracticalCodeLibrary
 */

/**
 * 简单面包屑输出.
 */
function mysite_breadcrumbs() {
	echo '<nav class="breadcrumbs"><a href="' . esc_url( home_url( '/' ) ) . '">Home</a>';

	if ( is_singular() ) {
		echo ' / <span>' . esc_html( get_the_title() ) . '</span>';
	}

	echo '</nav>';
}
