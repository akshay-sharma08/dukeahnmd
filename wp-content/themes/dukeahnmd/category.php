<?php
/**
 * Native patient education category archive.
 *
 * @package DukeAhnMD
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main id="main-content" class="site-main patient-education-page patient-education-archive" tabindex="-1">
	<header class="interior-title-band">
		<div class="container interior-title-band__inner">
			<h1><?php single_cat_title(); ?></h1>
			<nav class="breadcrumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'dukeahnmd' ); ?>">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'dukeahnmd' ); ?></a>
				<span aria-hidden="true"> &gt; </span>
				<span aria-current="page"><?php single_cat_title(); ?></span>
			</nav>
		</div>
	</header>
	<div class="container patient-education-archive__container">
		<?php the_archive_description( '<div class="archive-description">', '</div>' ); ?>
		<?php if ( have_posts() ) : ?>
			<ul class="specialized-check-list patient-education-articles">
				<?php while ( have_posts() ) : ?>
					<?php the_post(); ?>
					<li><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></li>
				<?php endwhile; ?>
			</ul>
		<?php else : ?>
			<p><?php esc_html_e( 'No articles have been published in this category yet.', 'dukeahnmd' ); ?></p>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
