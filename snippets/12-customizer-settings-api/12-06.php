<?php
/**
 * 12-06 · 读取 option 并输出.
 *
 * @package PracticalCodeLibrary
 */

$phone = get_option( 'mysite_phone', '' );

if ( $phone ) {
	echo '<a href="tel:' . esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ) . '">' . esc_html( $phone ) . '</a>';
}
