<?php
/**
 * 15-03 · 检查用户能力.
 *
 * @package PracticalCodeLibrary
 */

if ( current_user_can( 'edit_posts' ) ) {
	echo '你可以编辑文章。';
}

if ( current_user_can( 'manage_options' ) ) {
	echo '你可以管理网站设置。';
}
