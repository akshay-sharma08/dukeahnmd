<?php
/**
 * Published insurance and affiliation labels and original link destinations.
 *
 * @package DukeAhnMD
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return the source directory in its original column and section order.
 *
 * Preserves the published coverage labels, including "Medical: NO". See V03
 * in OWNER-APPROVAL-REQUIRED.md before making any coverage or label changes.
 *
 * @return array<int, array<int, array<string, mixed>>>
 */
function dukeahnmd_insurances_affiliations_content() {
	return array(
		array(
			array(
				'id'      => 'ppos',
				'heading' => 'PPOs Accepted',
				'items'   => array(
					array( 'label' => 'AARP' ),
					array( 'label' => 'Aetna', 'url' => 'https://www.aetna.com/' ),
					array( 'label' => 'Blue Cross', 'url' => 'https://www.bluecrossca.com/' ),
					array( 'label' => 'Cigna', 'url' => 'https://www.cigna.com/' ),
					array( 'label' => 'Health Net', 'url' => 'https://www.healthnet.com/' ),
					array( 'label' => 'Multiplan', 'url' => 'https://www.multiplan.us/' ),
					array( 'label' => 'Tricare', 'url' => 'https://tricare.mil/' ),
					array( 'label' => 'United Health Care', 'url' => 'https://www.uhc.com/' ),
				),
			),
			array(
				'id'      => 'hospitals',
				'heading' => 'Hospital Affiliations',
				'items'   => array(
					array( 'label' => 'Los Alamitos Medical Center', 'url' => 'https://www.losalamitosmedctr.com/' ),
					array( 'label' => 'La Palma Intercommunity Hospital', 'url' => 'https://lapalmaintercommunityhospital.com/' ),
				),
			),
		),
		array(
			array(
				'id'      => 'ipas',
				'heading' => 'IPAs',
				'items'   => array(
					array( 'label' => 'Alamitos IPA', 'url' => 'http://coasthealthcare.net/1_AIPA.htm' ),
					array( 'label' => 'Alignment Health Plan', 'url' => 'https://www.alignmenthealthplan.com/' ),
					array( 'label' => 'Angeles IPA', 'url' => 'https://angelesipa.com/' ),
					array( 'label' => 'AppleCare IPA', 'url' => 'https://www.applecaremedical.com/' ),
					array( 'label' => 'Asian Community Medical Group' ),
					array( 'label' => 'Associated Dignity Med Group' ),
					array( 'label' => 'Brand New Day', 'url' => 'https://www.bndhmo.com/en' ),
					array( 'label' => 'Brookshire IPA', 'url' => 'https://careclosetome.com/' ),
					array( 'label' => 'CA Pacific Physicians', 'url' => 'http://www.healthsmartmso.com/ourClients.php' ),
					array( 'label' => 'Caremore', 'url' => 'http://www.caremore.com/' ),
					array( 'label' => 'Global Care Medical Grp', 'url' => 'https://globalcaremedgroup.com/' ),
					array( 'label' => 'Health Care LA IPA', 'url' => 'https://healthcarela.org/' ),
					array( 'label' => 'Healthy New Life Medical Corporation' ),
					array( 'label' => 'LA Care Health Plan', 'url' => 'https://www.lacare.org/' ),
					array( 'label' => 'Lakewood IPA', 'url' => 'https://careclosetome.com/' ),
					array( 'label' => 'Nexus IPA', 'url' => 'https://www.nexusipa.com/' ),
					array( 'label' => 'Noble Mid-Orange County', 'url' => 'https://nobleamaipa.com/' ),
					array( 'label' => 'Optum Care Network IPA', 'url' => 'https://www.optum.com/care/locations/california/optum-california.html' ),
					array( 'label' => 'Orange County Physicians IPA' ),
					array( 'label' => 'Prime Healthcare Services', 'url' => 'https://www.primehealthcare.com/' ),
					array( 'label' => 'St. Mary', 'url' => 'https://careclosetome.com/' ),
				),
			),
		),
		array(
			array(
				'id'      => 'surgery-centers',
				'heading' => 'Surgery Centers',
				'items'   => array(
					array( 'label' => 'Los Alamitos Surgical Center', 'url' => 'http://www.losalamitossurgerycenter.com/contact.php' ),
					array( 'label' => 'MemorialCare Outpatient Surgical Center Long Beach', 'url' => 'http://www.longbeachoutpatientsurgery.com/' ),
					array( 'label' => 'Unicare Surgery Center', 'url' => 'https://www.unicaresurgery.com/' ),
					array( 'label' => 'Prime Surgical Center of Newport Beach', 'url' => 'https://www.primesurgicalcenters.com/location/newport-beach' ),
				),
			),
			array(
				'id'      => 'covered-ca',
				'heading' => 'Covered CA',
				'items'   => array(
					array( 'label' => 'Blue Shield', 'url' => 'https://www.blueshieldca.com/' ),
					array( 'label' => 'CalOptima', 'url' => 'https://www.caloptima.org/' ),
					array( 'label' => 'Health Net', 'url' => 'https://www.healthnet.com/' ),
				),
			),
			array(
				'id'      => 'other-affiliations',
				'heading' => 'Other Affiliations',
				'items'   => array(
					array( 'label' => 'Premier ACO', 'url' => 'http://premieraco.com/' ),
					array( 'label' => 'ProHealth Partners', 'url' => 'http://prohealthpartners.com/' ),
				),
			),
			array(
				'id'      => 'medicare',
				'heading' => 'Medicare: YES',
			),
			array(
				'id'      => 'medical',
				'heading' => 'Medical: NO',
			),
		),
	);
}
