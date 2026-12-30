<?php
/**
 * 07-05 · 后台 Dashboard 小组件.
 *
 * @package PracticalCodeLibrary
 */

/**
 * 后台 Dashboard 小组件.
 */
function mysite_add_dashboard_widget() {
	wp_add_dashboard_widget(
		'mysite_quick_notes',
		'网站维护清单',
		'mysite_dashboard_widget_html'
	);
}
add_action( 'wp_dashboard_setup', 'mysite_add_dashboard_widget' );

/**
 * 后台 Dashboard 小组件.
 */
function mysite_dashboard_widget_html() {
	echo '<ul><li>测试表单邮件</li><li>检查插件更新</li><li>确认备份状态</li></ul>';
}
