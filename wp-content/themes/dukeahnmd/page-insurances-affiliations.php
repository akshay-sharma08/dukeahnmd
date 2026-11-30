<?php
/**
 * Insurances & Affiliations page layout.
 *
 * @package DukeAhnMD
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$insurance_content = dukeahnmd_insurances_affiliations_content();

get_header();
?>
<main id="main-content" class="site-main insurances-page" tabindex="-1">
	<header class="interior-title-band">
		<div class="container interior-title-band__inner">
			<h1><?php echo esc_html( get_the_title() ); ?></h1>
			<nav class="breadcrumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'dukeahnmd' ); ?>">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'dukeahnmd' ); ?></a>
				<span aria-hidden="true"> &gt; </span>
				<span aria-current="page"><?php esc_html_e( 'Insurances & Affiliations', 'dukeahnmd' ); ?></span>
			</nav>
		</div>
	</header>
	<div class="container insurances-page__container">
		<?php if ( '' !== trim( (string) get_post_field( 'post_content', get_the_ID() ) ) ) : ?>
			<div class="insurances-editor-content"><?php the_content(); ?></div>
		<?php else : ?>
			<?php get_template_part( 'template-parts/sections/insurances-affiliations', null, array( 'content' => $insurance_content ) ); ?>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
