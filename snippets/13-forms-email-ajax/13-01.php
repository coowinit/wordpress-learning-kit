<?php
/**
 * 13-01 · 表单 HTML：nonce 和 action.
 *
 * @package PracticalCodeLibrary
 */

?>
<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
	<input type="hidden" name="action" value="mysite_contact_form">
	<?php wp_nonce_field( 'mysite_contact_form', 'mysite_contact_nonce' ); ?>

	<input aria-label="姓名" type="text" name="name" placeholder="Name" required>
	<input aria-label="邮箱" type="email" name="email" placeholder="Email" required>
	<textarea aria-label="留言" name="message" placeholder="Message" required></textarea>
	<button type="submit">Submit</button>
</form>
