<?php
/**
 * 15-02 · 给角色添加能力.
 *
 * @package PracticalCodeLibrary
 */

/**
 * 给角色添加能力.
 */
function mysite_add_cap_to_editor() {
	$role = get_role( 'editor' );

	if ( $role ) {
		$role->add_cap( 'manage_woocommerce' );
	}
}
