<?php
/**
 * B5-03 · regions.
 *
 * @package WPLBusiness
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'wp_head',
	static function () {
		if ( is_preview() || ! is_singular( 'wpl_product' ) || defined( 'ICL_SITEPRESS_VERSION' ) || function_exists( 'pll_languages_list' )
		|| ! apply_filters( 'wpl_emit_alternates', true ) ) {
			return;
		}
		$versions = wpl_versions( get_queried_object_id() );
		$default  = apply_filters( 'wpl_default_market', 'en-US' );
		if ( isset( $versions[ $default ] ) ) {
			$versions['x-default'] = $versions[ $default ];
		}
		foreach ( $versions as $tag => $id ) {
			printf( '<link rel="alternate" hreflang="%s" href="%s">', esc_attr( $tag ), esc_url( get_permalink( $id ) ) );
		}
	}
);
