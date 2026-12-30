<?php
/**
 * B1-02 · products.
 *
 * @package WPLBusiness
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'add_meta_boxes_wpl_product',
	static function () {
		add_meta_box(
			'wpl_specs',
			'产品规格',
			static function ( $post ) {
				wp_nonce_field( 'wpl_specs_' . $post->ID, 'wpl_specs_token' );
				foreach ( array(
					'sku'     => '型号',
					'finish'  => '表面',
					'section' => '结构',
					'pdf'     => '资料 PDF 地址',
				) as $key => $label ) {
					printf(
						'<p><label>%s <input class="widefat" name="wpl_spec[%s]" value="%s"></label></p>',
						esc_html( $label ),
						esc_attr( $key ),
						esc_attr( get_post_meta( $post->ID, '_wpl_' . $key, true ) )
					);
				}
			},
			'wpl_product'
		);
	}
);
add_action(
	'save_post_wpl_product',
	static function ( $id ) {
		if ( ! current_user_can( 'edit_post', $id ) || wp_is_post_autosave( $id )
		|| ! isset( $_POST['wpl_specs_token'] ) || ! is_string( $_POST['wpl_specs_token'] )
		|| ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['wpl_specs_token'] ) ), 'wpl_specs_' . $id ) ) {
			return;
		}
		foreach ( array( 'sku', 'finish', 'section', 'pdf' ) as $key ) {
			if ( isset( $_POST['wpl_spec'][ $key ] ) && is_string( $_POST['wpl_spec'][ $key ] ) ) {
				$value = sanitize_text_field( wp_unslash( $_POST['wpl_spec'][ $key ] ) );
				if ( 'pdf' === $key ) {
					$value = esc_url_raw( $value, array( 'https' ) );
				}
				update_post_meta( $id, '_wpl_' . $key, wp_slash( $value ) );
			}
		}
	}
);
