<?php
/**
 * Office Info page layout.
 *
 * @package DukeAhnMD
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$office_info = dukeahnmd_office_info_content();
$page_title  = isset( $args['page_title'] ) ? $args['page_title'] : get_the_title();

get_header();
?>
<main id="main-content" class="site-main office-page" tabindex="-1">
	<header class="interior-title-band">
		<div class="container interior-title-band__inner">
			<h1><?php echo esc_html( $page_title ); ?></h1>
			<nav class="breadcrumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'dukeahnmd' ); ?>">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'dukeahnmd' ); ?></a>
				<span aria-hidden="true"> / </span>
				<span aria-current="page">Office Info</span>
			</nav>
		</div>
	</header>
	<div class="container office-page__container">
		<?php if ( '' !== trim( (string) get_post_field( 'post_content', get_the_ID() ) ) ) : ?>
			<div class="office-editor-content"><?php the_content(); ?></div>
		<?php else : ?>
			<?php get_template_part( 'template-parts/sections/office-info', null, array( 'content' => $office_info ) ); ?>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
