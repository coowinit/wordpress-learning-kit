<?php
/**
 * B2-05 · Private follow-up desk.
 *
 * @package WPLBusiness
 */

defined( 'ABSPATH' ) || exit;

/** Workflow values. */
function wpl_stages() {
	return array(
		'new'       => '待联系',
		'contacted' => '已联系',
		'qualified' => '有效询盘',
		'quoted'    => '已报价',
		'won'       => '已成交',
		'lost'      => '已关闭',
	);
}

add_filter(
	'manage_wpl_lead_posts_columns',
	static function ( $cols ) {
		$cols['wpl_status'] = '进度 / 负责人 / 下次跟进';
		$cols['wpl_origin'] = '首次 → 末次 / CRM';
		return $cols;
	}
);
add_action(
	'manage_wpl_lead_posts_custom_column',
	static function ( $column, $id ) {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		if ( 'wpl_status' === $column ) {
			$stage = get_post_meta( $id, '_wpl_stage', true );
			$due   = get_post_meta( $id, '_wpl_due', true );
			$late  = $due && $due < current_time( 'Y-m-d' ) && ! in_array( $stage, array( 'won', 'lost' ), true );
			echo esc_html( ( wpl_stages()[ $stage ] ?? '待联系' ) . ' · ' . get_post_meta( $id, '_wpl_owner', true ) . ' · ' . ( $late ? '逾期 ' : '' ) . $due );
		} elseif ( 'wpl_origin' === $column ) {
			$sync = get_post_meta( $id, '_wpl_sync', true );
			echo esc_html( wpl_sources( $id ) . ' · CRM ' . ( $sync ? $sync : '未同步' ) );
		}
	},
	10,
	2
);

add_action(
	'restrict_manage_posts',
	static function ( $type ) {
		if ( 'wpl_lead' !== $type || ! current_user_can( 'manage_options' ) ) {
			return;
		}
		wp_nonce_field( 'wpl_filter', 'wpl_filter_token', false );
		echo '<select name="wpl_stage_filter"><option value="">所有跟进阶段</option>';
		foreach ( wpl_stages() as $key => $label ) {
			printf( '<option value="%s" %s>%s</option>', esc_attr( $key ), selected( get_query_var( 'wpl_current_stage' ), $key, false ), esc_html( $label ) );
		}
		echo '</select>';
	}
);
add_action(
	'pre_get_posts',
	static function ( $query ) {
		if ( ! is_admin() || ! $query->is_main_query() || 'wpl_lead' !== $query->get( 'post_type' ) || ! current_user_can( 'manage_options' )
		|| ! isset( $_GET['wpl_filter_token'], $_GET['wpl_stage_filter'] ) || ! is_string( $_GET['wpl_filter_token'] ) || ! is_string( $_GET['wpl_stage_filter'] )
		|| ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['wpl_filter_token'] ) ), 'wpl_filter' ) ) {
			return;
		}
		$stage = sanitize_key( wp_unslash( $_GET['wpl_stage_filter'] ) );
		if ( isset( wpl_stages()[ $stage ] ) ) {
			$query->set( 'wpl_current_stage', $stage );
			$rules = array(
				array(
					'key'   => '_wpl_stage',
					'value' => $stage,
				),
			);
			if ( 'new' === $stage ) {
				$rules['relation'] = 'OR';
				$rules[]           = array(
					'key'     => '_wpl_stage',
					'compare' => 'NOT EXISTS',
				);
			}
			$query->set( 'meta_query', $rules );
		}
	}
);

add_action(
	'add_meta_boxes_wpl_lead',
	static function () {
		add_meta_box(
			'wpl_work',
			'询盘跟进',
			static function ( $post ) {
				if ( ! current_user_can( 'manage_options' ) ) {
					return;
				}
				$id = $post->ID;
				wp_nonce_field( 'wpl_work_' . $id, 'wpl_work_nonce' );
				echo '<p>' . esc_html( get_post_meta( $id, '_wpl_email', true ) ) . ' · ' . esc_html( get_post_meta( $id, '_wpl_intent', true ) ) . '</p>';
				echo '<p>' . esc_html( get_post_meta( $id, '_wpl_details', true ) ) . '</p>';
				echo '<p>首次 → 末次（来源 / 媒介 / 活动） ' . esc_html( wpl_sources( $id ) ) . '</p>';
				echo '<label>阶段 <select name="wpl_stage">';
				foreach ( wpl_stages() as $key => $label ) {
					printf( '<option value="%s" %s>%s</option>', esc_attr( $key ), selected( get_post_meta( $id, '_wpl_stage', true ), $key, false ), esc_html( $label ) );
				}
				echo '</select></label>';
				printf( ' <label>负责人 <input name="wpl_owner" maxlength="60" value="%s"></label> <label>下次跟进 <input type="date" name="wpl_due" value="%s"></label>', esc_attr( get_post_meta( $id, '_wpl_owner', true ) ), esc_attr( get_post_meta( $id, '_wpl_due', true ) ) );
				echo '<p><label>追加跟进记录<textarea class="widefat" name="wpl_note" maxlength="1000"></textarea></label></p>';
				echo '<p>CRM ' . esc_html( get_post_meta( $id, '_wpl_sync', true ) ) . ' · ' . esc_html( get_post_meta( $id, '_wpl_result', true ) ) . '</p>';
				if ( wpl_crm_enabled() && get_post_meta( $id, '_wpl_crm', true ) ) {
					echo '<label><input type="checkbox" name="wpl_retry" value="yes"> 更新时加入 CRM 同步队列（含邮箱与留言）</label>';
				} else {
					echo '<p>CRM 未配置或本条未授权，不发送。</p>';
				}
				foreach ( array_reverse( get_post_meta( $id, '_wpl_history', false ) ) as $line ) {
					echo '<p>' . esc_html( $line ) . '</p>';
				}
			},
			'wpl_lead',
			'normal',
			'high'
		);
	}
);
add_action(
	'save_post_wpl_lead',
	static function ( $id ) {
		if ( ! current_user_can( 'manage_options' ) || 'private' !== get_post_status( $id ) || wp_is_post_autosave( $id )
		|| ! isset( $_POST['wpl_work_nonce'] ) || ! is_string( $_POST['wpl_work_nonce'] )
		|| ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['wpl_work_nonce'] ) ), 'wpl_work_' . $id ) ) {
			return;
		}
		$stage = isset( $_POST['wpl_stage'] ) && is_string( $_POST['wpl_stage'] ) ? sanitize_key( wp_unslash( $_POST['wpl_stage'] ) ) : '';
		$owner = isset( $_POST['wpl_owner'] ) && is_string( $_POST['wpl_owner'] ) ? sanitize_text_field( wp_unslash( $_POST['wpl_owner'] ) ) : '';
		$due   = isset( $_POST['wpl_due'] ) && is_string( $_POST['wpl_due'] ) ? sanitize_text_field( wp_unslash( $_POST['wpl_due'] ) ) : '';
		$note  = isset( $_POST['wpl_note'] ) && is_string( $_POST['wpl_note'] ) ? sanitize_textarea_field( wp_unslash( $_POST['wpl_note'] ) ) : '';
		if ( ! isset( wpl_stages()[ $stage ] ) || strlen( $note ) > 4000 || strlen( $owner ) > 240 || ( '' !== $due && ( ! preg_match( '/^(\d{4})-(\d{2})-(\d{2})$/D', $due, $parts ) || ! checkdate( (int) $parts[2], (int) $parts[3], (int) $parts[1] ) ) ) ) {
			return;
		}
		$changed = false;
		foreach ( array(
			'stage' => $stage,
			'owner' => $owner,
			'due'   => $due,
		) as $field => $value ) {
			if ( get_post_meta( $id, '_wpl_' . $field, true ) !== $value ) {
				update_post_meta( $id, '_wpl_' . $field, wp_slash( $value ) );
				$changed = true;
			}
		}
		if ( $changed || '' !== $note ) {
			add_post_meta( $id, '_wpl_history', wp_slash( current_time( 'mysql' ) . ' · #' . get_current_user_id() . ' · ' . wpl_stages()[ $stage ] . ' · ' . $owner . ' · ' . $due . ' · ' . $note ) );
		}
		if ( $changed || ( isset( $_POST['wpl_retry'] ) && is_string( $_POST['wpl_retry'] ) && 'yes' === sanitize_key( wp_unslash( $_POST['wpl_retry'] ) ) ) ) {
			wpl_queue_lead( $id );
		}
	}
);
