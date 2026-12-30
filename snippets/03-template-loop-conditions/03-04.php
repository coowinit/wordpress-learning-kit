<?php
/**
 * 03-04 · 条件判断：不同页面输出不同内容.
 *
 * @package PracticalCodeLibrary
 */

if ( is_front_page() ) {
	echo '<p>这里是首页。</p>';
} elseif ( is_page( 'contact' ) ) {
	echo '<p>这里是联系页面。</p>';
} elseif ( is_single() ) {
	echo '<p>这里是文章详情页。</p>';
}
