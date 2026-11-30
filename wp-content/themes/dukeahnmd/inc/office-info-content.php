<?php
/**
 * Published Office Info page copy and document references.
 *
 * @package DukeAhnMD
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return the original published Office Info details.
 *
 * @return array<string, mixed>
 */
function dukeahnmd_office_info_content() {
	return array(
		'appointment_heading' => 'Contact Us To Make an Appointment By',
		'appointment_label'   => 'Los Alamitos Office:',
		'phone'               => '(562) 583-2250',
		'nearby_heading'      => 'Conveniently Nearby',
		'nearby'              => array( 'Hospital', 'Laboratory', 'Urgent Care' ),
		'location_heading'    => 'Our Location',
		'address'             => array( '3700 Katella Ave., Suite C', 'Los Alamitos, CA, 90720' ),
		'fax'                 => '(562) 583-2254',
		'map_embed_url'       => 'https://www.google.com/maps/embed/v1/place?q=3700%20Katella%20Ave.%2C%20Suite%20C%20Los%20Alamitos%2C%20CA%2090720&key=AIzaSyAZyeIVdmAU8H-TfgiQQrDZAdBMhq9fXqY',
		'bring_heading'       => 'What to bring to your appointment',
		'documents'           => array(
			array(
				'label' => 'ProHealth Patient Information Sheet',
				'file'  => 'Pt.-Information-Sheet-Dr.DukeAhn_compressed.pdf',
			),
			array(
				'label' => 'ProHealth Financial Policy',
				'file'  => 'Prohealth_Financial_Policy_2of2.pdf',
			),
			array(
				'label' => 'ProHealth Patient Past Medical History',
				'file'  => 'ProHealth_Patient_Past_Medical_History.pdf',
			),
			array(
				'label' => 'ProHealth New Problem Questionnaire',
				'file'  => 'ProHealth_New_Problem_Questionnaire.pdf',
			),
		),
		'other_items'         => array(
			'Insurance Card',
			'Driver’s Licence or State Issued Photo ID',
			'Payment Options: All co-pays are due at the time of the service',
		),
		'after_hours_heading' => 'After Hours',
		'after_hours'         => 'If patient needs immediate attention after recent medical treatment.',
		'languages_heading'   => 'Languages Spoken',
		'languages'           => array( 'English', 'Spanish' ),
		'exchange_heading'    => 'This office is connected to Health Information Exchanges for the following',
		'exchanges'           => array( 'Quest Lab', 'Lab Corp', 'Path, Inc.' ),
	);
}
