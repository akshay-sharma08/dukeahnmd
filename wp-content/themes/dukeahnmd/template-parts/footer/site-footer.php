<?php
/**
 * Reusable footer with an optional native menu.
 *
 * @package DukeAhnMD
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<footer id="colophon" class="site-footer">
	<div class="container site-footer__inner">
		<?php if ( has_nav_menu( 'footer' ) ) : ?>
			<nav aria-label="<?php esc_attr_e( 'Footer navigation', 'dukeahnmd' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'menu_id'        => 'footer-menu',
						'menu_class'     => 'menu footer-menu',
						'fallback_cb'    => false,
					)
				);
				?>
			</nav>
		<?php endif; ?>
		<p class="site-copyright">
			<?php
			printf(
				/* translators: 1: Current year, 2: Site name. */
				esc_html__( 'Copyright © %1$s %2$s. All rights reserved.', 'dukeahnmd' ),
				esc_html( wp_date( 'Y' ) ),
				esc_html( get_bloginfo( 'name' ) )
			);
			?>
		</p>
	</div>
</footer>
