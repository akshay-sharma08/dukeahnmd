<?php
/**
 * Reusable header container.
 *
 * @package DukeAhnMD
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<header id="masthead" class="site-header">
	<div class="container site-header__inner">
		<?php get_template_part( 'template-parts/header/branding' ); ?>
		<?php get_template_part( 'template-parts/header/navigation' ); ?>
	</div>
</header>
