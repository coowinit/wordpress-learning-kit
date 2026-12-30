<?php
/**
 * 07-03 · 设置页表单.
 *
 * @package PracticalCodeLibrary
 */

/**
 * 设置页表单.
 */
function mysite_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	?>
	<div class="wrap">
		<h1>My Site Settings</h1>
		<form method="post" action="options.php">
			<?php settings_fields( 'mysite_settings_group' ); ?>
			<label>
				电话：
				<input type="text" name="mysite_phone" value="<?php echo esc_attr( get_option( 'mysite_phone', '' ) ); ?>">
			</label>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}
