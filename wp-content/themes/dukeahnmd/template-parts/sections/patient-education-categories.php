<?php
/**
 * Shared dynamic category list for the services template and editor shortcode.
 *
 * @package DukeAhnMD
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$categories = dukeahnmd_patient_education_categories();
?>
<?php if ( $categories ) : ?>
	<ul class="specialized-check-list specialized-education-list patient-education-categories">
		<?php foreach ( $categories as $category ) : ?>
			<?php
			$category_url = get_category_link( $category->term_id );
			if ( is_wp_error( $category_url ) ) {
				continue;
			}
			?>
			<li><a href="<?php echo esc_url( $category_url ); ?>"><?php echo esc_html( $category->name ); ?></a></li>
		<?php endforeach; ?>
	</ul>
<?php endif; ?>
