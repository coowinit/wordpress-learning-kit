<?php
/**
 * B5-01 · regions.
 *
 * @package WPLBusiness
 */

defined( 'ABSPATH' ) || exit;

/**
 * Language tags and local contact routes.
 */
function wpl_markets() {
	return apply_filters(
		'wpl_markets',
		array(
			'en-US' => array( 'United States', '/us/contact/' ),
			'en-AU' => array( 'Australia', '/au/contact/' ),
			'de-DE' => array( 'Deutschland', '/de/kontakt/' ),
			'pl-PL' => array( 'Polska', '/pl/kontakt/' ),
		)
	);
}
add_action(
	'add_meta_boxes_wpl_product',
	static function () {
		add_meta_box(
			'wpl_region',
			'市场与翻译组',
			static function ( $post ) {
				wp_nonce_field( 'wpl_region_' . $post->ID, 'wpl_region_token' );
				echo '<select name="wpl_market"><option value="">未指定</option>';
				foreach ( wpl_markets() as $tag => $item ) {
					printf(
						'<option value="%s" %s>%s</option>',
						esc_attr( $tag ),
						selected( get_post_meta( $post->ID, '_wpl_market', true ), $tag, false ),
						esc_html( $item[0] )
					);
				}
				printf( '</select><label> 翻译组 <input name="wpl_group" value="%s"></label>', esc_attr( get_post_meta( $post->ID, '_wpl_group', true ) ) );
			},
			'wpl_product'
		);
	}
);
add_action(
	'save_post_wpl_product',
	static function ( $id ) {
		if ( ! current_user_can( 'edit_post', $id ) || wp_is_post_autosave( $id )
		|| ! isset( $_POST['wpl_region_token'], $_POST['wpl_market'], $_POST['wpl_group'] )
		|| ! is_string( $_POST['wpl_region_token'] ) || ! is_string( $_POST['wpl_market'] ) || ! is_string( $_POST['wpl_group'] )
		|| ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['wpl_region_token'] ) ), 'wpl_region_' . $id ) ) {
			return;
		}
		$tag = sanitize_text_field( wp_unslash( $_POST['wpl_market'] ) );
		update_post_meta( $id, '_wpl_market', isset( wpl_markets()[ $tag ] ) ? $tag : '' );
		update_post_meta( $id, '_wpl_group', sanitize_key( wp_unslash( $_POST['wpl_group'] ) ) );
	}
);
