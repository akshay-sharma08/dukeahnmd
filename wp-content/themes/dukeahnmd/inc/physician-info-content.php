<?php
/**
 * Published physician identity and biography.
 *
 * @package DukeAhnMD
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return the original Physician Info page copy and portrait.
 *
 * @return array<string, mixed>
 */
function dukeahnmd_physician_info_content() {
	return array(
		'name'       => 'About Duke Ahn, M.D.',
		'credential' => 'Board Certified in Orthopaedic Surgery Fellow of the American Academy of Orthopaedic Surgeons',
		'portrait'   => 'duke-ahn-portrait.jpg',
		'biography'  => array(
			'Duke Ahn, M.D., graduated from Northwestern University Medical School in Chicago, Illinois. He successfully completed his internship in General Surgery and residency in Orthopaedic Surgery at the University of Alabama, Birmingham. He also pursued one year of advanced research in joint biomechanics during his training. He has been in practice since 1998 and is board certified by the American Board of Orthopaedic Surgery. Dr. Ahn is also currently a fellow of the American Academy of Orthopaedic Surgeons and is a Qualified Medical Evaluator (QME).',
			'In addition to his general orthopaedic practice, Dr. Ahn specializes in total hip and knee replacements as well as knee and shoulder arthroscopy.',
		),
	);
}
