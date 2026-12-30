<?php
/**
 * 15-05 · 添加用户资料字段.
 *
 * @package PracticalCodeLibrary
 */

/**
 * 添加用户资料字段.
 *
 * @param WP_User $user 用户对象.
 */
function mysite_user_profile_field( $user ) {
	wp_nonce_field( 'mysite_department_' . $user->ID, 'mysite_department_nonce' );
	?>
	<h2>额外信息</h2>
	<table class="form-table">
		<tr>
			<th><label for="department">部门</label></th>
			<td><input type="text" name="department" value="<?php echo esc_attr( get_user_meta( $user->ID, 'department', true ) ); ?>"></td>
		</tr>
	</table>
	<?php
}
add_action( 'show_user_profile', 'mysite_user_profile_field' );
add_action( 'edit_user_profile', 'mysite_user_profile_field' );
