<?php
/**
 * Keep content editing in WordPress's built-in classic editor.
 *
 * @package DukeAhnMD
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Disable the block editor for native posts and pages without installing a plugin.
 *
 * @param bool   $use_block_editor Whether the block editor is enabled.
 * @param string $post_type        Post type being edited.
 * @return bool Whether the block editor should be used.
 */
function dukeahnmd_use_block_editor( $use_block_editor, $post_type ) {
	if ( in_array( $post_type, array( 'post', 'page' ), true ) ) {
		return false;
	}

	return $use_block_editor;
}
add_filter( 'use_block_editor_for_post_type', 'dukeahnmd_use_block_editor', 10, 2 );
