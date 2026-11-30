<?php
/**
 * Homepage assembled from the live reference content and reusable theme parts.
 *
 * @package DukeAhnMD
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$homepage_content = dukeahnmd_homepage_content();

get_header();
?>
<main id="main-content" class="site-main homepage" tabindex="-1">
	<?php get_template_part( 'template-parts/sections/homepage', 'introduction', array( 'content' => $homepage_content ) ); ?>
	<?php get_template_part( 'template-parts/sections/homepage', 'calls-to-action', array( 'content' => $homepage_content ) ); ?>
	<?php get_template_part( 'template-parts/sections/homepage', 'services-education', array( 'content' => $homepage_content ) ); ?>
	<?php get_template_part( 'template-parts/sections/homepage', 'carousel', array( 'content' => $homepage_content ) ); ?>
</main>
<?php
get_footer();
