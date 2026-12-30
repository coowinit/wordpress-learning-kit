<?php
/**
 * B5-02 · regions.
 *
 * @package WPLBusiness
 */

defined( 'ABSPATH' ) || exit;

/**
 * Return the published members of one translation group.
 *
 * @param int $id Current product.
 */
function wpl_versions( $id ) {
	$group = get_post_meta( $id, '_wpl_group', true );
	if ( ! $group || 'wpl_product' !== get_post_type( $id ) ) {
		return array();
	}
	$cached = wpl_group_cache( $group );
	if ( null !== $cached ) {
		return in_array( $id, $cached, true ) ? $cached : array();
	}
	$ids      = get_posts(
		array(
			'post_type'      => 'wpl_product',
			'post_status'    => 'publish',
			'has_password'   => false,
			'posts_per_page' => count( wpl_markets() ) + 1,
			'fields'         => 'ids',
			'meta_key'       => '_wpl_group',
			'meta_value'     => $group,
		)
	);
	$versions = array();
	foreach ( $ids as $product ) {
		$tag = get_post_meta( $product, '_wpl_market', true );
		if ( ! isset( wpl_markets()[ $tag ] ) || isset( $versions[ $tag ] ) ) {
			return array();
		}
		$versions[ $tag ] = $product;
	}
	wpl_group_cache( $group, count( $versions ) > 1 ? $versions : array() );
	return in_array( $id, $versions, true ) && count( $versions ) > 1 ? $versions : array();
}
