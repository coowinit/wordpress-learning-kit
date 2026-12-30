<?php
/**
 * 09-05 · 短代码输出查询结果.
 *
 * @package PracticalCodeLibrary
 */

/**
 * 短代码输出查询结果.
 */
function mysite_latest_posts_shortcode() {
	$q = new WP_Query(
		array(
			'posts_per_page' => 3,
			'post_status'    => 'publish',
		)
	);

	ob_start();

	if ( $q->have_posts() ) {
		echo '<ul class="latest-posts">';
		while ( $q->have_posts() ) {
			$q->the_post();
			echo '<li><a href="' . esc_url( get_permalink() ) . '">' . esc_html( get_the_title() ) . '</a></li>';
		}
		echo '</ul>';
		wp_reset_postdata();
	}

	return ob_get_clean();
}
add_shortcode( 'mysite_latest_posts', 'mysite_latest_posts_shortcode' );
