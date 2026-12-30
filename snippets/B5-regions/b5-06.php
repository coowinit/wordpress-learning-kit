<?php
/**
 * B5-06 · Business library.
 *
 * @package WPLBusiness
 */

defined( 'ABSPATH' ) || exit;

/**
 * Request-local cache shared by language links and the region menu.
 *
 * @param string     $group Translation group.
 * @param array|null $values Map to store.
 */
function wpl_group_cache( $group, $values = null ) {
	static $cache = array();
	$key          = wp_json_encode( array( get_current_blog_id(), $group, get_option( 'wpl_revision', 'initial' ), array_keys( wpl_markets() ) ) );
	if ( null !== $values ) {
		$cache[ $key ] = $values;
	}
	return $cache[ $key ] ?? null;
}

add_action(
	'add_meta_boxes_wpl_product',
	static function () {
		add_meta_box(
			'wpl_check',
			'译本与发布检查',
			static function ( $post ) {
				$id       = $post->ID;
				$market   = get_post_meta( $id, '_wpl_market', true );
				$versions = wpl_versions( $id );
				$issues   = array();
				if ( ! isset( wpl_markets()[ $market ] ) || ! get_post_meta( $id, '_wpl_group', true ) ) {
					$issues[] = '请指定市场和翻译组。';
				} elseif ( ! $versions ) {
					$issues[] = '未输出互链。请检查是否至少有两个公开无密码译本，组内是否存在重复或未指定的市场。';
				} else {
					$missing  = array_diff( array_keys( wpl_markets() ), array_keys( $versions ) );
					$issues[] = '已发布市场：' . implode( ', ', array_keys( $versions ) );
					if ( $missing ) {
						$issues[] = '尚未覆盖（按业务需要补充）：' . implode( ', ', $missing );
					}
				}
				if ( ! has_post_thumbnail( $id ) ) {
					$issues[] = '缺少特色图。';
				}
				if ( ! get_post_meta( $id, '_wpl_sku', true ) ) {
					$issues[] = '请核对产品型号。';
				}
				if ( ! has_excerpt( $id ) && ! get_post_meta( $id, '_wpl_description', true ) ) {
					$issues[] = '请填写摘要或描述。';
				}
				foreach ( $issues as $issue ) {
					echo '<p>' . esc_html( $issue ) . '</p>';
				}
			},
			'wpl_product',
			'side'
		);
	}
);
