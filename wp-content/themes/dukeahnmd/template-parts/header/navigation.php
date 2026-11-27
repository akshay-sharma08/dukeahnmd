<?php
/**
 * Accessible, progressively enhanced primary menu.
 *
 * @package DukeAhnMD
 */

if ( ! defined( 'ABSPATH' ) || ! has_nav_menu( 'primary' ) ) {
	return;
}
?>
<nav class="primary-navigation" aria-label="<?php esc_attr_e( 'Primary navigation', 'dukeahnmd' ); ?>" data-navigation>
	<button class="menu-toggle" type="button" aria-controls="primary-menu" aria-expanded="false" hidden>
		<?php esc_html_e( 'Menu', 'dukeahnmd' ); ?>
	</button>
	<?php
	wp_nav_menu(
		array(
			'theme_location' => 'primary',
			'container'      => false,
			'menu_id'        => 'primary-menu',
			'menu_class'     => 'menu primary-menu',
			'fallback_cb'    => false,
		)
	);
	?>
</nav>
