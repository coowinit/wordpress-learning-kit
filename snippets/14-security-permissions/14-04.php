<?php
/**
 * 14-04 · escape 输出.
 *
 * @package PracticalCodeLibrary
 */

echo '<p>' . esc_html( $name ) . '</p>';
echo '<input value="' . esc_attr( $name ) . '">';
echo '<a href="' . esc_url( $url ) . '">Visit</a>';
echo wp_kses_post( $allowed_html_content );
