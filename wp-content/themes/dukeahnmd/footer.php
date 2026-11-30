<?php
/**
 * Shared site footer and document closing.
 *
 * @package DukeAhnMD
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_template_part( 'template-parts/footer/site-footer' );
get_template_part( 'template-parts/accessibility/toolbar' );
wp_footer();
?>
</body>
</html>
