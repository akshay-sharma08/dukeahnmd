<?php
/**
 * Native custom logo with a site-name fallback.
 *
 * @package DukeAhnMD
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="site-branding">
	<?php if ( has_custom_logo() ) : ?>
		<?php the_custom_logo(); ?>
	<?php else : ?>
		<a class="custom-logo-link" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><img class="custom-logo" src="<?php echo esc_url( get_theme_file_uri( '/assets/images/prohealth-logo.png' ) ); ?>" width="222" height="77" alt="ProHealth Partners"></a>
	<?php endif; ?>
</div>
