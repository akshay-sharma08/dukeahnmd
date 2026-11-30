<?php
/**
 * Physician Info page layout.
 *
 * @package DukeAhnMD
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$physician_info = dukeahnmd_physician_info_content();

get_header();
?>
<main id="main-content" class="site-main physician-info-page" tabindex="-1">
	<header class="interior-title-band">
		<div class="container interior-title-band__inner">
			<h1><?php echo esc_html( get_the_title() ); ?></h1>
			<nav class="breadcrumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'dukeahnmd' ); ?>">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'dukeahnmd' ); ?></a>
				<span aria-hidden="true"> &gt; </span>
				<span aria-current="page"><?php esc_html_e( 'Physician Info', 'dukeahnmd' ); ?></span>
			</nav>
		</div>
	</header>
	<div class="container physician-info-page__container">
		<?php if ( '' !== trim( (string) get_post_field( 'post_content', get_the_ID() ) ) ) : ?>
			<div class="physician-info-editor-content"><?php the_content(); ?></div>
		<?php else : ?>
			<?php get_template_part( 'template-parts/sections/physician-info', null, array( 'content' => $physician_info ) ); ?>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
