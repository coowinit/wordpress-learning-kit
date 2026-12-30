<?php
/**
 * B3-02 · seo.
 *
 * @package WPLBusiness
 */

defined( 'ABSPATH' ) || exit;

/**
 * Print a JSON-LD object with markup delimiters escaped.
 *
 * @param array $data Schema fields.
 */
function wpl_jsonld( $data ) {
	$data['@context'] = 'https://schema.org';
	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE ) . '</script>';
}
add_action(
	'wp_head',
	static function () {
		if ( wpl_owns_head() ) {
			wpl_jsonld(
				array(
					'@type' => 'Organization',
					'@id'   => home_url( '/#supplier' ),
					'name'  => get_bloginfo( 'name' ),
					'url'   => home_url( '/' ),
				)
			);
		}
	}
);
