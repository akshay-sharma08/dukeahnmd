<?php
/**
 * Front-end asset loading.
 *
 * @package DukeAhnMD
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Use the asset modification time to invalidate browser caches during development.
 *
 * @param string $relative_path Asset path relative to the theme directory.
 * @return string Asset version, falling back to the theme version.
 */
function dukeahnmd_asset_version( $relative_path ) {
	$path = get_theme_file_path( $relative_path );

	if ( is_file( $path ) ) {
		return (string) filemtime( $path );
	}

	return wp_get_theme()->get( 'Version' );
}

/**
 * Enqueue local CSS and dependency-free JavaScript using the WordPress APIs.
 *
 * @return void
 */
function dukeahnmd_enqueue_assets() {
	wp_enqueue_style(
		'dukeahnmd-main',
		get_theme_file_uri( '/assets/css/main.css' ),
		array(),
		dukeahnmd_asset_version( '/assets/css/main.css' )
	);

	wp_enqueue_script(
		'dukeahnmd-navigation',
		get_theme_file_uri( '/assets/js/navigation.js' ),
		array(),
		dukeahnmd_asset_version( '/assets/js/navigation.js' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	wp_enqueue_script(
		'dukeahnmd-sticky-header',
		get_theme_file_uri( '/assets/js/sticky-header.js' ),
		array(),
		dukeahnmd_asset_version( '/assets/js/sticky-header.js' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	wp_enqueue_script(
		'dukeahnmd-accessibility',
		get_theme_file_uri( '/assets/js/accessibility.js' ),
		array(),
		dukeahnmd_asset_version( '/assets/js/accessibility.js' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	if ( is_front_page() ) {
		wp_enqueue_script(
			'dukeahnmd-homepage-carousel',
			get_theme_file_uri( '/assets/js/homepage-carousel.js' ),
			array(),
			dukeahnmd_asset_version( '/assets/js/homepage-carousel.js' ),
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
	}
}
add_action( 'wp_enqueue_scripts', 'dukeahnmd_enqueue_assets' );

/**
 * Use the original published favicon unless a WordPress Site Icon is set.
 *
 * The reference site's favicon and ProHealth logo are the same image.
 *
 * @return void
 */
function dukeahnmd_favicon() {
	if ( has_site_icon() ) {
		return;
	}

	$favicon_url = add_query_arg(
		'ver',
		dukeahnmd_asset_version( '/assets/images/prohealth-logo.png' ),
		get_theme_file_uri( '/assets/images/prohealth-logo.png' )
	);
	?>
	<link rel="icon" type="image/png" href="<?php echo esc_url( $favicon_url ); ?>">
	<link rel="apple-touch-icon" href="<?php echo esc_url( $favicon_url ); ?>">
	<?php
}
add_action( 'wp_head', 'dukeahnmd_favicon', 99 );
