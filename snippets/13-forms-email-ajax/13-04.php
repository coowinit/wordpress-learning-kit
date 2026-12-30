<?php
/**
 * 13-04 · 保存提交记录为 CPT.
 *
 * @package PracticalCodeLibrary
 */

add_action(
	'init',
	function () {
		register_post_type(
			'contact_submission',
			array(
				'label'        => '网站询盘',
				'public'       => false,
				'show_ui'      => true,
				'show_in_rest' => false,
				'supports'     => array( 'title', 'editor' ),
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
 * 保存提交记录为 CPT.
 *
 * @param string $name 联系人.
 * @param string $email 联系邮箱.
 * @param string $message 留言.
 */
function mysite_save_submission( $name, $email, $message ) {
	$id = wp_insert_post(
		wp_slash(
			array(
				'post_type'    => 'contact_submission',
				'post_status'  => 'private',
				'post_title'   => $name . ' - ' . current_time( 'mysql' ),
				'post_content' => $message,
				'meta_input'   => array(
					'_email'        => $email,
					'_notification' => 'pending',
				),
			)
		),
		true
	);
	if ( ! $id || is_wp_error( $id ) ) {
		return new WP_Error( 'storage' );
	}
	if ( 'private' !== get_post_status( $id ) || get_post_meta( $id, '_email', true ) !== $email || 'pending' !== get_post_meta( $id, '_notification', true ) || get_post_field( 'post_content', $id, 'raw' ) !== $message ) {
		if ( ! wp_delete_post( $id, true ) ) {
			do_action( 'mysite_incomplete_submission', $id );
		}
		return new WP_Error( 'storage' );
	}
	return $id;
}

add_filter(
	'manage_contact_submission_posts_columns',
	function ( $columns ) {
		$columns['enquiry_info'] = '联系邮箱 / 通知';
		return $columns;
	}
);

add_action(
	'manage_contact_submission_posts_custom_column',
	function ( $column, $id ) {
		if ( 'enquiry_info' === $column && current_user_can( 'manage_options' ) ) {
			$labels = array(
				'accepted' => '邮件已受理',
				'failed'   => '发送失败，请跟进',
			);
			$status = get_post_meta( $id, '_notification', true );
			echo esc_html( get_post_meta( $id, '_email', true ) . ' / ' . ( $labels[ $status ] ?? '待核查' ) );
		}
	},
	10,
	2
);
