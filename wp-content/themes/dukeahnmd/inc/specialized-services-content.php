<?php
/**
 * Published Specialized Services and Patient Education content.
 *
 * @package DukeAhnMD
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return the published service links, videos, and patient education categories.
 *
 * @return array<string, mixed>
 */
function dukeahnmd_specialized_services_content() {
	return array(
		'services'   => array(
			array(
				'label' => 'PRP Injections',
				'url'   => 'https://orthoinfo.aaos.org/en/treatment/platelet-rich-plasma-prp',
			),
			array(
				'label' => 'Stem Cell Injections',
				'url'   => 'https://orthoinfo.aaos.org/en/treatment/articular-cartilage-restoration',
			),
		),
		'joint_heading' => 'Total joint reconstruction:',
		'joint_services' => array(
			'total hip replacement',
			'total knee replacement',
			'unicompartmental knee replacement',
		),
		'other_services' => array(
			'Sports Medicine and Arthroscopy',
			'Rehabilitation and surgery of the foot and ankle',
			'Shoulder reconstruction: Total shoulder replacement',
			'Fractures and orthopedic trauma',
		),
		'education_intro' => 'Please feel free to browse our expanded Patient Education library using the topics listed below.',
		'videos_heading' => 'Videos',
		'videos' => array(
			array(
				'label' => 'Anterior Total Hip Replacement – 13 days post op',
				'url'   => 'https://www.youtube.com/watch?v=nlkqYm9hcco&feature=youtu.be',
			),
			array(
				'label' => 'Anterior Total Hip Replacement – 3 months post op',
				'url'   => 'https://www.youtube.com/watch?v=9S56ce0gYFM&feature=youtu.be',
			),
			array(
				'label' => 'Total Knee Replacement – 8 days post op',
				'url'   => 'https://www.youtube.com/watch?v=QmmtISU7cS4&feature=youtu.be',
			),
		),
		'categories' => array(
			array( 'label' => 'En Español', 'slug' => 'en-espanol' ),
			array( 'label' => 'Foot and Ankle', 'slug' => 'foot-and-ankle' ),
			array( 'label' => 'General', 'slug' => 'general' ),
			array( 'label' => 'Joint Diseases', 'slug' => 'joint-diseases' ),
			array( 'label' => 'Orthopaedic Evaluation', 'slug' => 'orthopaedic-evaluation' ),
			array( 'label' => 'Pediatrics', 'slug' => 'pediatrics' ),
			array( 'label' => 'Sports Medicine', 'slug' => 'sports-medicine' ),
			array( 'label' => 'Surgery and Total Joint Replacement', 'slug' => 'surgery-and-total-joint-replacement' ),
			array( 'label' => 'Trauma', 'slug' => 'trauma' ),
			array( 'label' => 'Your Hip', 'slug' => 'your-hip' ),
			array( 'label' => 'Your Knee', 'slug' => 'your-knee' ),
			array( 'label' => 'Your Shoulder', 'slug' => 'your-shoulder' ),
		),
	);
}
