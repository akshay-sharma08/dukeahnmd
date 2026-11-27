<?php
/**
 * Basic front page. Reference-site sections will be implemented separately.
 *
 * @package DukeAhnMD
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main id="main-content" class="site-main container" tabindex="-1">
	<?php
	if ( have_posts() ) {
		while ( have_posts() ) {
			the_post();
			get_template_part( 'template-parts/sections/content', is_home() ? 'summary' : 'page' );
		}

		if ( is_home() ) {
			the_posts_pagination();
		}
	} else {
		get_template_part( 'template-parts/sections/content', 'none' );
	}
	?>
</main>
<?php
get_footer();
