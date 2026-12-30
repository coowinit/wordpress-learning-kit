<?php
/**
 * B6-06 · Business library.
 *
 * @package WPLBusiness
 */

defined( 'ABSPATH' ) || exit;

/**
 * Sample an isolated cold transient and two warm reads, never the public key.
 *
 * @param array $filters Public catalog conditions.
 */
function wpl_benchmark( $filters ) {
	if ( ! current_user_can( 'manage_options' ) ) {
		return array();
	}
	$query = wpl_catalog_query( $filters );
	if ( ! $query ) {
		return array();
	}
	$key  = 'wpl_probe_' . wp_generate_uuid4();
	$rows = array();
	try {
		for ( $i = 0;$i < 3;$i++ ) {
			$before = get_num_queries();
			$start  = hrtime( true );
			$ids    = get_transient( $key );
			$hit    = false !== $ids;
			if ( ! $hit ) {
				$ids = get_posts( $query );
				set_transient( $key, $ids, 60 );
			}
			$rows[] = array(
				'hit'     => $hit,
				'ms'      => round( ( hrtime( true ) - $start ) / 1000000, 3 ),
				'queries' => get_num_queries() - $before,
				'count'   => count( $ids ),
			);
		}
	} finally {
		delete_transient( $key );
	}
	return $rows;
}
add_action(
	'admin_menu',
	static function () {
		add_management_page(
			'产品目录性能',
			'产品目录性能',
			'manage_options',
			'wpl-probe',
			static function () {
				if ( ! current_user_can( 'manage_options' ) ) {
					return;
				}
				echo '<div class="wrap"><h1>产品目录性能</h1><p>独立临时缓存，一次填充、两次读取。仅测 ID 查询与缓存，不清空站点缓存，不代表整页加载速度。</p><form method="post">';
				wp_nonce_field( 'wpl_probe', 'wpl_probe_token' );
				echo '<label>系列 slug <input name="series"></label> <select name="market"><option value="">全部市场</option>';
				foreach ( wpl_markets() as $tag => $market ) {
					printf( '<option value="%s">%s</option>', esc_attr( $tag ), esc_html( $tag ) );
				}
				echo '</select><button class="button button-primary">运行对照</button></form>';
				if ( isset( $_POST['wpl_probe_token'], $_POST['series'], $_POST['market'] ) && is_string( $_POST['wpl_probe_token'] ) && is_string( $_POST['series'] ) && is_string( $_POST['market'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['wpl_probe_token'] ) ), 'wpl_probe' ) ) {
					$filters = array(
						'series' => sanitize_title( wp_unslash( $_POST['series'] ) ),
						'market' => sanitize_text_field( wp_unslash( $_POST['market'] ) ),
					);
					echo '<p>系列 / 市场：' . esc_html( implode( ' / ', $filters ) ) . '</p>';
					echo '<table class="widefat"><thead><tr><th>缓存</th><th>耗时 ms</th><th>SQL 次数</th><th>返回条数</th></tr></thead><tbody>';
					foreach ( wpl_benchmark( $filters ) as $row ) {
						printf( '<tr><td>%s</td><td>%s</td><td>%d</td><td>%d</td></tr>', $row['hit'] ? '命中' : '未命中', esc_html( $row['ms'] ), absint( $row['queries'] ), absint( $row['count'] ) );
					}
					echo '</tbody></table>';
				}
				echo '</div>';
			}
		);
	}
);
