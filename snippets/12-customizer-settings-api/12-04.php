<?php
/**
 * 12-04 · 输出动态 CSS.
 *
 * @package PracticalCodeLibrary
 */

/**
 * 输出动态 CSS.
 */
function mysite_output_customizer_css() {
	$color = get_theme_mod( 'mysite_brand_color', '#1e3a8a' );
	?>
	<style>
		:root {
			--brand-color: <?php echo esc_html( $color ); ?>;
		}
	</style>
	<?php
}
add_action( 'wp_head', 'mysite_output_customizer_css' );
