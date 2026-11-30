<?php
/**
 * Homepage content transcribed from the current public reference homepage.
 *
 * @package DukeAhnMD
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return the homepage copy and links in their original section order.
 *
 * @return array<string, mixed>
 */
function dukeahnmd_homepage_content() {
	return array(
		'introduction' => array(
			'name'        => 'Duke Ahn, M.D.',
			'credential'  => 'Board Certified in Orthopaedic Surgery Fellow of the American Academy of Orthopaedic Surgeons',
			'portrait'    => 'duke-ahn-portrait.jpg',
			'office'      => array(
				'heading' => 'Office Information:',
				'lines'   => array( '3700 Katella Ave., Suite C', 'Los Alamitos, CA, 90720', 'Ph: (562) 583-2250', 'Fax: (562) 583-2254' ),
			),
			'hours'       => array(
				'heading' => 'Office Hours:',
				'lines'   => array( '8:00am – 5:00pm', 'Monday - Friday' ),
			),
			'quote'       => '"I get real satisfaction helping people get better by improving their quality of life. My favorite aspect of physician-patient relationship is earning patients\' trust and working together to achieve their goals."',
			'badges'      => array(
				array( 'image' => 'abos-orthopaedic-surgery.svg', 'alt' => 'American Board Of Orthopaedic Surgery Logo' ),
				array( 'image' => 'abos-sports-medicine.svg', 'alt' => 'American Board Of Orthopaedic Surgery (Orthopaedic Sports Medicine) Logo' ),
			),
			'affiliation' => 'A Proud Member of ProHealth Partners Medical Group: ProHealth Partners represents the most comprehensive and well established physician medical group in the Greater Long Beach Area and surrounding communities. With over 40 different physician offices in the area patients are never more than 5 minutes away from a ProHealth office. While our physicians represent a diverse range of medical specialties, backgrounds, and geographic locations, they are unique in one way. All ProHealth physicians enjoy the professional independence to ensure that the health care needs of patients will always be the first priority.',
			'prohealth'   => 'https://www.prohealthpartners.com/',
			'privacy'     => 'assets/documents/notice-privacy-practices.pdf',
		),
		'practice_media' => array(
			'telehealth' => array( 'image' => 'telehealth-services.jpg', 'alt' => 'Telehealth Services are Available by doctor' ),
			'mako_image' => array( 'image' => 'mako-robot.jpg', 'alt' => 'Meko Robot Logo' ),
			'mako_text'  => 'Dr. Duke Ahn is part of a growing network of orthopaedic surgeons around the world that are transforming joint replacement surgery with Mako® Robotic-Arm Assisted Technology.',
			'stryker'    => 'https://patients.stryker.com/mako-robotic-arm-assisted-technology',
			'videos'     => array(
				array( 'title' => 'Mako Total Knee Replacement 4 months post op', 'url' => 'https://www.youtube.com/watch?v=rU-2wValChc&feature=youtu.be' ),
				array( 'title' => 'Anterior Total Hip Replacement 13 days post op', 'url' => 'https://www.youtube.com/watch?v=nlkqYm9hcco&feature=youtu.be' ),
				array( 'title' => 'Anterior Total Hip Replacement 3 months post op', 'url' => 'https://www.youtube.com/watch?v=9S56ce0gYFM&feature=youtu.be' ),
				array( 'title' => '(PRP) Platelet Rich Plasma Injections', 'url' => 'https://youtu.be/FtVbwuc6qjY' ),
			),
			'disclaimer' => 'There are no guarantees concerning the level of success you may experience. The results that other patients have experienced are in no way indicative of the results you may experience. Each individual\'s success depends on his or her personal situation. Dr. Ahn cannot guarantee your results and/or success.',
		),
		'calls_to_action' => array(
			'panels' => array(
				array( 'icon' => '▤', 'title' => 'Harris CareTracker Patient Portal', 'text' => 'Get your online access to your medical information and other features. Dr. Ahn is automated on the Harris CareTracker Physician EMR System.', 'button' => 'Log In', 'url' => 'https://www.healthtracker.com/' ),
				array( 'icon' => '▦', 'title' => 'Please call us to schedule your appointment', 'text' => '', 'button' => 'Call Now', 'url' => '/contact-us/' ),
				array( 'icon' => '✓', 'title' => 'Major Insurances Accepted', 'text' => 'Dr. Cohen participates in most major HMO & PPO Plans as well as Medicare.', 'button' => 'Learn More', 'url' => '/insurances-affiliations/' ),
			),
		),
		'services_education' => array(
			'services' => array(
				array( 'text' => 'Sports Medicine and Arthroscopy of the Shoulder, Knee and Ankle', 'url' => '/specialized-services/' ),
				array( 'text' => 'PRP Injections', 'url' => 'https://orthoinfo.aaos.org/en/treatment/platelet-rich-plasma-prp' ),
				array( 'text' => 'Stem Cell Injections', 'url' => 'https://orthoinfo.aaos.org/en/treatment/articular-cartilage-restoration' ),
			),
			'joint_title' => 'Total joint reconstruction:',
			'joints'      => array( 'total hip replacement', 'total knee replacement', 'unicompartmental knee replacement' ),
			'education_left'  => array( 'Videos', 'Joint Diseases', 'Your Hip' ),
			'education_right' => array( 'Your Knee', 'Your Shoulder', 'Orthopaedic Evaluation' ),
		),
		'carousel' => array(
			'slides' => array(
				array( 'image' => 'carousel-insurance.jpg', 'alt' => 'Patient speaking with a doctor', 'title' => 'Major Insurances Accepted', 'text' => 'Most HMO and PPO plans as well as Medicare accepted' ),
				array( 'image' => 'carousel-appointments.jpg', 'alt' => 'Sports injury during a game', 'title' => 'Same or Next Day Appointments', 'text' => 'Same Day or Next Day Appointments for Established Patients' ),
				array( 'image' => 'carousel-community.jpg', 'alt' => 'Orthopaedic joint replacement implants', 'title' => 'Helping families and individuals for over 15 years', 'text' => 'Over 15 years in the Long Beach & Los Alamitos communities' ),
			),
		),
	);
}
