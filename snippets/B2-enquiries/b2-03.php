<?php
/**
 * B2-03 · enquiries.
 *
 * @package WPLBusiness
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	static function () {
		register_post_type(
			'wpl_lead',
			array(
				'label'        => '企业询盘',
				'public'       => false,
				'show_ui'      => true,
				'show_in_rest' => false,
				'supports'     => array( 'title' ),
				'map_meta_cap' => false,
				'capabilities' => array_fill_keys(
					array(
						'edit_post',
						'read_post',
						'delete_post',
						'edit_posts',
						'edit_others_posts',
						'publish_posts',
						'read_private_posts',
						'read',
						'delete_posts',
						'delete_private_posts',
						'delete_published_posts',
						'delete_others_posts',
						'edit_private_posts',
						'edit_published_posts',
						'create_posts',
					),
					'manage_options'
				),
			)
		);
	}
);

/**
 * Save a private enquiry before attempting notification.
 *
 * @param int    $product Product ID.
 * @param string $email Validated email.
 * @param string $intent Request type.
 * @param string $details Sanitized message.
 * @param string $key Duplicate check key.
 * @param array  $tags Validated attribution.
 */
function wpl_record_lead( $product, $email, $intent, $details, $key, $tags = array() ) {
	$required = array(
		'_wpl_email'   => $email,
		'_wpl_details' => $details,
		'_wpl_product' => (string) $product,
		'_wpl_intent'  => $intent,
		'_wpl_stage'   => 'new',
		'_wpl_mail'    => 'pending',
		'_wpl_consent' => current_time( 'mysql', true ),
		'_wpl_event'   => wp_generate_uuid4(),
	) + $tags;
	$id       = wp_insert_post(
		wp_slash(
			array(
				'post_type'   => 'wpl_lead',
				'post_status' => 'private',
				'post_title'  => $intent . ' · #' . $product . ' · ' . current_time( 'mysql' ),
				'meta_input'  => $required,
			)
		),
		true
	);
	if ( is_wp_error( $id ) || ! $id ) {
		return new WP_Error( 'storage' );
	}
	$valid = 'private' === get_post_status( $id );
	foreach ( $required as $field => $value ) {
		if ( get_post_meta( $id, $field, true ) !== $value ) {
			$valid = false;
			break;
		}
	}
	if ( ! $valid ) {
		if ( ! wp_delete_post( $id, true ) ) {
			do_action( 'wpl_incomplete_lead', $id );
		}
		return new WP_Error( 'storage' );
	}
	set_transient( $key, $required['_wpl_event'], MINUTE_IN_SECONDS );
	$sent = wp_mail( get_option( 'admin_email' ), 'New enquiry #' . $id, admin_url( 'edit.php?post_type=wpl_lead' ) );
	update_post_meta( $id, '_wpl_mail', $sent ? 'accepted' : 'failed' );
	do_action( 'wpl_recorded', $id );
	return $id;
}
add_filter(
	'manage_wpl_lead_posts_columns',
	static function ( $cols ) {
		$cols['wpl_details'] = '邮箱 / 留言 / 通知';
		return $cols;
	}
);
add_action(
	'manage_wpl_lead_posts_custom_column',
	static function ( $column, $id ) {
		if ( 'wpl_details' === $column && current_user_can( 'manage_options' ) ) {
			foreach ( array( '_wpl_email', '_wpl_details', '_wpl_mail' ) as $key ) {
				echo esc_html( get_post_meta( $id, $key, true ) ) . '<br>';
			}
		}
	},
	10,
	2
);
