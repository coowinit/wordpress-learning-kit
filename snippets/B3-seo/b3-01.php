<?php
/**
 * B3-01 · seo.
 *
 * @package WPLBusiness
 */

defined( 'ABSPATH' ) || exit;

/**
 * Give existing SEO plugins precedence.
 */
function wpl_owns_head() {
	return is_singular( 'wpl_product' ) && ! is_preview() && 'publish' === get_post_status( get_queried_object_id() ) && ! get_post_field( 'post_password', get_queried_object_id() )
		&& ! defined( 'WPSEO_VERSION' ) && ! defined( 'RANK_MATH_VERSION' )
		&& ! defined( 'AIOSEO_VERSION' ) && apply_filters( 'wpl_emit_seo', true );
}
add_action(
	'wp_head',
	static function () {
		if ( ! wpl_owns_head() ) {
			return;
		}
		$desc = wpl_summary( get_queried_object_id() );
		if ( '' !== $desc ) {
			printf( '<meta name="description" content="%s">', esc_attr( $desc ) );
		}
		if ( false === has_action( 'wp_head', 'rel_canonical' ) ) {
			printf( '<link rel="canonical" href="%s">', esc_url( wp_get_canonical_url( get_queried_object_id() ) ) );
		}
	},
	5
);
