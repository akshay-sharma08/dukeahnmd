<?php
/**
 * Patient education uses native WordPress categories and posts.
 *
 * @package DukeAhnMD
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Include empty topics so editors can prepare categories before publishing posts.
 * The unused WordPress starter category is not a patient education topic.
 *
 * @return WP_Term[]
 */
function dukeahnmd_patient_education_categories() {
	$uncategorized = get_term_by( 'slug', 'uncategorized', 'category' );
	$categories    = get_categories(
		array(
			'hide_empty' => false,
			'orderby'    => 'name',
			'order'      => 'ASC',
			'exclude'    => $uncategorized ? array( $uncategorized->term_id ) : array(),
		)
	);

	return is_wp_error( $categories ) ? array() : $categories;
}

/**
 * Allow the dynamic list inside an editor-managed Specialized Services page.
 *
 * @return string
 */
function dukeahnmd_patient_education_categories_shortcode() {
	ob_start();
	get_template_part( 'template-parts/sections/patient-education-categories' );
	return ob_get_clean();
}
add_shortcode( 'dukeahnmd_patient_education_categories', 'dukeahnmd_patient_education_categories_shortcode' );

/**
 * Match the reference archives: display the complete list of article links.
 *
 * @param WP_Query $query Current query.
 * @return void
 */
function dukeahnmd_patient_education_archive_query( $query ) {
	if ( ! is_admin() && $query->is_main_query() && $query->is_category() ) {
		$query->set( 'posts_per_page', -1 );
	}
}
add_action( 'pre_get_posts', 'dukeahnmd_patient_education_archive_query' );
