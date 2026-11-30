<?php
/**
 * Accessible, progressively enhanced primary menu.
 *
 * @package DukeAhnMD
 */

if ( ! defined( 'ABSPATH' ) ) {
	return;
}

$has_primary_menu = has_nav_menu( 'primary' );
?>
<nav class="primary-navigation" aria-label="<?php esc_attr_e( 'Primary navigation', 'dukeahnmd' ); ?>" data-navigation>
	<button class="menu-toggle" type="button" aria-controls="primary-menu" aria-expanded="false" hidden>
		<?php esc_html_e( 'Menu', 'dukeahnmd' ); ?>
	</button>
	<?php if ( $has_primary_menu ) : ?>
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
	<?php else : ?>
		<?php
		$primary_links = array(
			__( 'Home', 'dukeahnmd' )                       => '/',
			__( 'Office Info', 'dukeahnmd' )                => '/office-info/',
			__( 'Specialized Services', 'dukeahnmd' )       => '/specialized-services/',
			__( 'Physician Info', 'dukeahnmd' )             => '/physician-info/',
			__( 'Insurances & Affiliations', 'dukeahnmd' )  => '/insurances-affiliations/',
			__( 'Contact Us', 'dukeahnmd' )                 => '/contact-us/',
		);
		?>
		<ul id="primary-menu" class="menu primary-menu">
			<?php foreach ( $primary_links as $label => $path ) : ?>
				<?php
				$is_current = ( '/' === $path && is_front_page() ) || ( '/' !== $path && is_page( trim( $path, '/' ) ) );
				?>
				<li class="menu-item<?php echo $is_current ? ' current-menu-item' : ''; ?>">
					<a href="<?php echo esc_url( home_url( $path ) ); ?>"<?php echo $is_current ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $label ); ?></a>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>
</nav>
