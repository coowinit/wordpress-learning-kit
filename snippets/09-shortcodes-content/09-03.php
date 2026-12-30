<?php
/**
 * 09-03 · 用 ob_start 写复杂 HTML.
 *
 * @package PracticalCodeLibrary
 */

/**
 * 用 ob_start 写复杂 HTML.
 *
 * @param array|string $atts 短代码属性.
 */
function mysite_contact_card_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'title' => 'Contact Us',
			'email' => 'info@example.com',
		),
		$atts,
		'mysite_contact_card'
	);

	ob_start();
	?>
	<div class="contact-card">
		<h3><?php echo esc_html( $atts['title'] ); ?></h3>
		<p><?php echo esc_html( $atts['email'] ); ?></p>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'mysite_contact_card', 'mysite_contact_card_shortcode' );
