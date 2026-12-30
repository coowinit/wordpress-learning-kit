<?php
/**
 * B6-05 · Business library.
 *
 * @package WPLBusiness
 */

defined( 'ABSPATH' ) || exit;

/**
 * Opt-in, once per product page. Use only when this is the main visual.
 */
function wpl_hero_image() {
	static $shown = false;
	if ( $shown || ! is_singular( 'wpl_product' ) || post_password_required() || ! has_post_thumbnail( get_queried_object_id() ) ) {
		return '';
	}
	$image = get_the_post_thumbnail(
		get_queried_object_id(),
		'large',
		array(
			'fetchpriority' => 'high',
			'loading'       => 'eager',
			'decoding'      => 'async',
			'class'         => 'wpl-hero',
		)
	);
	$shown = (bool) $image;
	return $image;
}
add_shortcode( 'wpl_hero', 'wpl_hero_image' );
