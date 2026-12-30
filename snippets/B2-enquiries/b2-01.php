<?php
/**
 * B2-01 · enquiries.
 *
 * @package WPLBusiness
 */

defined( 'ABSPATH' ) || exit;

add_shortcode(
	'wpl_enquiry',
	static function () {
		$id = get_the_ID();
		if ( 'wpl_product' !== get_post_type( $id ) || post_password_required( $id ) ) {
			return '';
		}
		wp_enqueue_script( 'wpl-form', plugins_url( 'b2-04.js', __FILE__ ), array(), '2.3.0', true );
		ob_start();
		?>
	<form data-text="<?php echo esc_attr( wp_json_encode( array( wpl_label( 'Sending…', $id ), wpl_label( 'Thank you. Your enquiry has been received.', $id ), wpl_label( 'Unable to confirm receipt. Please check before retrying.', $id ), wpl_label( 'Refresh and check the form.', $id ), wpl_label( 'Already received. Please wait.', $id ), wpl_label( 'Unable to save. Try again later.', $id ) ) ) ); ?>" class="wpl-lead" method="post" action="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>">
		<input type="hidden" name="action" value="wpl_enquire">
		<input type="hidden" name="product" value="<?php echo absint( $id ); ?>">
		<input type="hidden" name="proof" value="<?php echo esc_attr( wp_create_nonce( 'wpl_lead_' . $id ) ); ?>">
		<label><?php echo esc_html( wpl_label( 'Business email', $id ) ); ?> <input name="email" type="email" maxlength="254" required></label>
		<label><?php echo esc_html( wpl_label( 'Request', $id ) ); ?> <select name="intent"><option value="quote"><?php echo esc_html( wpl_label( 'Quote', $id ) ); ?></option><option value="sample"><?php echo esc_html( wpl_label( 'Sample', $id ) ); ?></option><option value="dealer"><?php echo esc_html( wpl_label( 'Dealership', $id ) ); ?></option></select></label>
		<label><?php echo esc_html( wpl_label( 'Project details', $id ) ); ?> <textarea name="details" maxlength="2000" required></textarea></label>
		<input type="text" name="extra_site" hidden tabindex="-1" autocomplete="off">
		<label><input type="checkbox" name="agree" value="yes" required> <?php echo esc_html( wpl_label( 'Contact me about this request.', $id ) ); ?></label>
		<?php if ( wpl_crm_enabled() ) : ?>
<label><input type="checkbox" name="crm" value="yes"> <?php echo esc_html( wpl_label( 'Allow transfer of this enquiry to our CRM for follow-up (optional).', $id ) ); ?></label>
	<?php endif; ?>
		<?php the_privacy_policy_link(); ?>
		<button type="submit"><?php echo esc_html( wpl_label( 'Send enquiry', $id ) ); ?></button>
		<p role="status"></p>
	</form>
		<?php
		return ob_get_clean();
	}
);
