<?php
/**
 * 08-06 · 类封装插件入口.
 *
 * @package PracticalCodeLibrary
 */

/** Plugin entry point. */
final class MySite_Toolkit {
	/**
	 * 类封装插件入口.
	 */
	public function __construct() {
		add_action( 'init', array( $this, 'init' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'assets' ) );
	}

	/**
	 * 类封装插件入口.
	 */
	public function init() {
		// 初始化功能.
	}

	/**
	 * 类封装插件入口.
	 */
	public function assets() {
		// 加载资源.
	}
}

new MySite_Toolkit();
