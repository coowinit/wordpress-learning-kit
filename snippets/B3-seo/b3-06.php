<?php
/**
 * B3-06 · Business library.
 *
 * @package WPLBusiness
 */

defined( 'ABSPATH' ) || exit;

/**
 * Link the visible product and its web page to the publisher.
 */
function wpl_page_graph() {
	if ( ! wpl_owns_head() ) {
		return;
	}
	$id   = get_queried_object_id();
	$url  = get_permalink( $id );
	$node = array(
		'@type'      => 'WebPage',
		'@id'        => $url . '#webpage',
		'url'        => $url,
		'name'       => wp_get_document_title(),
		'inLanguage' => wpl_language( $id ),
		'publisher'  => array( '@id' => home_url( '/#supplier' ) ),
		'mainEntity' => array( '@id' => $url . '#product' ),
	);
	if ( has_shortcode( get_post_field( 'post_content', $id ), 'wpl_breadcrumbs' ) ) {
		$node['breadcrumb'] = array( '@id' => $url . '#breadcrumb' );
	}
	wpl_jsonld( $node );
}
add_action( 'wp_head', 'wpl_page_graph', 12 );
