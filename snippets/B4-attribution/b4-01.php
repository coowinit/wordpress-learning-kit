<?php
/**
 * B4-01 · attribution.
 *
 * @package WPLBusiness
 */

defined( 'ABSPATH' ) || exit;

add_shortcode(
	'wpl_tracking',
	static function () {
		if ( ! is_singular( 'wpl_product' ) || post_password_required() ) {
			return '';
		}
		foreach ( array( 'b4-02', 'b4-03', 'b4-04', 'b4-05' ) as $file ) {
			$deps = 'b4-02' === $file ? array() : array( 'wpl-b4-02' );
			wp_enqueue_script( 'wpl-' . $file, plugins_url( $file . '.js', __FILE__ ), $deps, '2.3.0', true );
		}
		return '<label><input type="checkbox" data-wpl-consent> ' . esc_html( wpl_label( 'Allow session analytics (optional)', get_the_ID() ) ) . '</label> <label><input type="checkbox" data-wpl-ads> ' . esc_html( wpl_label( 'Allow ad conversion tracking (optional)', get_the_ID() ) ) . '</label>';
	}
);
