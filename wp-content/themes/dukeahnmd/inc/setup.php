<?php
/**
 * Native WordPress theme features and menu locations.
 *
 * @package DukeAhnMD
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register theme features after WordPress loads the theme.
 *
 * @return void
 */
function dukeahnmd_setup() {
	load_theme_textdomain( 'dukeahnmd' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );

	add_theme_support(
		'custom-logo',
		array(
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
			'navigation-widgets',
		)
	);

	register_nav_menus(
		array(
			'primary' => __( 'Primary navigation', 'dukeahnmd' ),
			'footer'  => __( 'Footer navigation', 'dukeahnmd' ),
		)
	);
}
add_action( 'after_setup_theme', 'dukeahnmd_setup' );
