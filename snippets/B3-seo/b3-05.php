<?php
/**
 * B3-05 · Business library.
 *
 * @package WPLBusiness
 */

defined( 'ABSPATH' ) || exit;

/**
 * Prefer an editorial summary, otherwise use the product excerpt.
 *
 * @param int $id Product ID.
 */
function wpl_summary( $id ) {
	$desc = get_post_meta( $id, '_wpl_description', true );
	return wp_strip_all_tags( $desc ? $desc : get_the_excerpt( $id ), true );
}

add_action(
	'add_meta_boxes_wpl_product',
	static function () {
		add_meta_box(
			'wpl_head',
			'搜索与分享',
			static function ( $post ) {
				wp_nonce_field( 'wpl_head_' . $post->ID, 'wpl_head_nonce' );
				printf( '<label>页面标题<input class="widefat" name="wpl_title" value="%s"></label>', esc_attr( get_post_meta( $post->ID, '_wpl_title', true ) ) );
				printf( '<label>描述<textarea class="widefat" name="wpl_description">%s</textarea></label>', esc_textarea( get_post_meta( $post->ID, '_wpl_description', true ) ) );
				echo '<p>留空时使用默认标题和摘要。分享图取自特色图片。已有 SEO 插件时请在其界面配置。</p>';
			},
			'wpl_product'
		);
	}
);
add_action(
	'save_post_wpl_product',
	static function ( $id ) {
		if ( ! current_user_can( 'edit_post', $id ) || wp_is_post_autosave( $id ) || ! isset( $_POST['wpl_head_nonce'] ) || ! is_string( $_POST['wpl_head_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['wpl_head_nonce'] ) ), 'wpl_head_' . $id ) ) {
			return;
		}
		foreach ( array( 'wpl_title', 'wpl_description' ) as $key ) {
			if ( isset( $_POST[ $key ] ) && is_string( $_POST[ $key ] ) ) {
				update_post_meta( $id, '_' . $key, wp_slash( sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) ) );
			}
		}
	}
);
add_filter(
	'document_title_parts',
	static function ( $parts ) {
		if ( wpl_owns_head() ) {
			$title = get_post_meta( get_queried_object_id(), '_wpl_title', true );
			if ( $title ) {
				$parts['title'] = $title;
			}
		}
		return $parts;
	}
);
add_action(
	'wp_head',
	static function () {
		if ( ! wpl_owns_head() ) {
			return;
		}
		$id      = get_queried_object_id();
		$image   = get_the_post_thumbnail_url( $id, 'full' );
		$summary = wpl_summary( $id );
		$title   = wp_get_document_title();
		$fields  = array(
			'og:type'             => 'website',
			'og:url'              => wp_get_canonical_url( $id ),
			'og:title'            => $title,
			'og:description'      => $summary,
			'og:image'            => $image,
			'og:locale'           => str_replace( '-', '_', wpl_language( $id ) ),
			'twitter:card'        => $image ? 'summary_large_image' : 'summary',
			'twitter:title'       => $title,
			'twitter:description' => $summary,
			'twitter:image'       => $image,
		);
		foreach ( array_filter( $fields ) as $name => $value ) {
			printf( '<meta %s="%s" content="%s">', str_starts_with( $name, 'og:' ) ? 'property' : 'name', esc_attr( $name ), esc_attr( $value ) );
		}
	},
	7
);
