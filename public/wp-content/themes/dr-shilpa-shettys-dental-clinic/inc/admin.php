<?php
/**
 * Admin simplification: a "Homepage" menu item and no blog screens.
 *
 * @package DrShilpaShettysDentalClinic
 * @author  Ananthakrishnan A <ananthakrishnan.ajayan@gmail.com>
 */

defined( 'ABSPATH' ) || exit;

/**
 * Adds a top-level "Homepage" item that opens the front page editor,
 * and removes the Posts and Comments screens this site does not use.
 *
 * @author Ananthakrishnan A <ananthakrishnan.ajayan@gmail.com>
 *
 * @return void
 */
function dssdc_admin_menu() {
	$front_page_id = (int) get_option( 'page_on_front' );

	if ( $front_page_id ) {
		add_menu_page(
			__( 'Homepage', 'dr-shilpa-shettys-dental-clinic' ),
			__( 'Homepage', 'dr-shilpa-shettys-dental-clinic' ),
			'edit_pages',
			'post.php?post=' . $front_page_id . '&action=edit',
			'',
			'dashicons-admin-home',
			2
		);
	}

	remove_menu_page( 'edit.php' );
	remove_menu_page( 'edit-comments.php' );
}
add_action( 'admin_menu', 'dssdc_admin_menu' );

/**
 * Uses the classic edit screen for the front page so only the Homepage fields show.
 *
 * @author Ananthakrishnan A <ananthakrishnan.ajayan@gmail.com>
 *
 * @param bool    $use_block_editor Whether the block editor would be used.
 * @param WP_Post $post             Post being edited.
 * @return bool Whether to use the block editor.
 */
function dssdc_front_page_editor( $use_block_editor, $post ) {
	if ( (int) get_option( 'page_on_front' ) === (int) $post->ID ) {
		return false;
	}

	return $use_block_editor;
}
add_filter( 'use_block_editor_for_post', 'dssdc_front_page_editor', 10, 2 );
