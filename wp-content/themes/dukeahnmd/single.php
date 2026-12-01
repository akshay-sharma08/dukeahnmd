<?php
/**
 * Patient education article with native editable post content.
 *
 * @package DukeAhnMD
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main id="main-content" class="site-main patient-education-page patient-education-single" tabindex="-1">
	<?php while ( have_posts() ) : ?>
		<?php
		the_post();
		$categories = get_the_category();
		$category   = $categories ? reset( $categories ) : null;
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
			<header class="interior-title-band">
				<div class="container interior-title-band__inner">
					<h1><?php the_title(); ?></h1>
					<nav class="breadcrumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'dukeahnmd' ); ?>">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'dukeahnmd' ); ?></a>
						<?php if ( $category ) : ?>
							<?php $category_url = get_category_link( $category->term_id ); ?>
							<?php if ( ! is_wp_error( $category_url ) ) : ?>
								<span aria-hidden="true"> &gt; </span>
								<a href="<?php echo esc_url( $category_url ); ?>"><?php echo esc_html( $category->name ); ?></a>
							<?php endif; ?>
						<?php endif; ?>
						<span aria-hidden="true"> &gt; </span>
						<span aria-current="page"><?php the_title(); ?></span>
					</nav>
				</div>
			</header>
			<div class="container patient-education-single__container">
				<?php if ( has_post_thumbnail() && ! post_password_required() ) : ?>
					<div class="entry-media"><?php the_post_thumbnail( 'large' ); ?></div>
				<?php endif; ?>
				<div class="entry-content">
					<?php
					the_content();
					wp_link_pages(
						array(
							'before' => '<nav class="page-links" aria-label="' . esc_attr__( 'Content pages', 'dukeahnmd' ) . '">',
							'after'  => '</nav>',
						)
					);
					?>
				</div>
			</div>
		</article>
	<?php endwhile; ?>
</main>
<?php
get_footer();
