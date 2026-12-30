<?php
/**
 * 17-04 · JSON-LD Organization 示例.
 *
 * @package PracticalCodeLibrary
 */

/**
 * JSON-LD Organization 示例.
 */
function mysite_organization_schema() {
	$data = array(
		'@context' => 'https://schema.org',
		'@type'    => 'Organization',
		'name'     => get_bloginfo( 'name' ),
		'url'      => home_url( '/' ),
	);

	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>';
}
add_action( 'wp_head', 'mysite_organization_schema' );
