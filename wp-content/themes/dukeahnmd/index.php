<?php
/**
 * Required fallback for posts, archives, search results, and unmatched requests.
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
		if ( is_archive() ) {
			the_archive_title( '<h1>', '</h1>' );
			the_archive_description( '<div class="archive-description">', '</div>' );
		}

		while ( have_posts() ) {
			the_post();
			get_template_part( 'template-parts/sections/content', is_singular() ? 'page' : 'summary' );
		}

		if ( ! is_singular() ) {
			the_posts_pagination();
		}
	} else {
		get_template_part( 'template-parts/sections/content', 'none' );
	}
	?>
</main>
<?php
get_footer();
