<?php
/**
 * Contact Us shares the Office Info layout and published content.
 *
 * @package DukeAhnMD
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_template_part(
	'page-office-info',
	null,
	array( 'page_title' => __( 'Office Information', 'dukeahnmd' ) )
);
