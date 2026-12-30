<?php
/**
 * 12-02 · 前台输出 theme_mod.
 *
 * @package PracticalCodeLibrary
 */

$footer_text = get_theme_mod( 'mysite_footer_text', '© My Website' );

echo '<p class="copyright">' . esc_html( $footer_text ) . '</p>';
