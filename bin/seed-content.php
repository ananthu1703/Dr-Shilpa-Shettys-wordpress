<?php
/**
 * One-off setup: activates the theme, creates the homepage, imports the Figma
 * photos and fills every field with the Figma content.
 *
 * Run from the project folder:
 *   php bin/wp --path=public eval-file bin/seed-content.php
 *
 * Safe to run again: existing media (matched by file name) is reused.
 *
 * @package DrShilpaShettysDentalClinic
 * @author  Ananthakrishnan A <ananthakrishnan.ajayan@gmail.com>
 */

defined( 'ABSPATH' ) || exit;

require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

switch_theme( 'dr-shilpa-shettys-dental-clinic' );

/**
 * Imports a file from design-source/media once and returns its attachment ID.
 *
 * @author Ananthakrishnan A <ananthakrishnan.ajayan@gmail.com>
 *
 * @param string $file File name inside design-source/media.
 * @param string $alt  Alternative text.
 * @return int Attachment ID.
 */
function dssdc_seed_media( $file, $alt ) {
	$existing = get_posts(
		array(
			'post_type'   => 'attachment',
			'post_status' => 'inherit',
			'numberposts' => 1,
			'fields'      => 'ids',
			'meta_query'  => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- one-off setup script.
				array(
					'key'     => '_wp_attached_file',
					'value'   => '/' . pathinfo( $file, PATHINFO_FILENAME ) . '(-scaled)?\\.' . pathinfo( $file, PATHINFO_EXTENSION ) . '$',
					'compare' => 'REGEXP',
				),
			),
		)
	);

	if ( $existing ) {
		update_post_meta( $existing[0], '_wp_attachment_image_alt', $alt );
		return (int) $existing[0];
	}

	$tmp = wp_tempnam( $file );
	copy( dirname( __DIR__ ) . '/design-source/media/' . $file, $tmp );

	$id = media_handle_sideload(
		array(
			'name'     => $file,
			'tmp_name' => $tmp,
		),
		0,
		$alt
	);

	if ( is_wp_error( $id ) ) {
		WP_CLI::error( $file . ': ' . $id->get_error_message() );
	}

	update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	WP_CLI::log( 'Imported ' . $file );

	return (int) $id;
}

$dssdc_home    = get_page_by_path( 'home' );
$dssdc_home_id = $dssdc_home ? $dssdc_home->ID : wp_insert_post(
	array(
		'post_type'   => 'page',
		'post_status' => 'publish',
		'post_title'  => 'Home',
		'post_name'   => 'home',
	)
);

update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $dssdc_home_id );
update_option( 'blogname', "Dr. Shilpa Shetty's Dental Clinic" );
update_option( 'blogdescription', 'Ethical Dentistry. Exceptional Hygiene. Personalised Care' );

foreach ( array(
	'hello-world' => 'post',
	'sample-page' => 'page',
) as $dssdc_slug => $dssdc_type ) {
	$dssdc_post = get_page_by_path( $dssdc_slug, OBJECT, $dssdc_type );

	if ( $dssdc_post ) {
		wp_delete_post( $dssdc_post->ID, true );
	}
}

$dssdc_media = array(
	'hero'         => dssdc_seed_media( 'hero-smiling-family.jpg', 'Smiling family giving a thumbs up at the dental clinic' ),
	'doctor'       => dssdc_seed_media( 'dr-shilpa-shetty.png', 'Dr. Shilpa Shetty, Prosthodontist' ),
	'service'      => dssdc_seed_media( 'service-general-dentistry.jpg', 'Dentist examining a smiling patient' ),
	'inauguration' => dssdc_seed_media( 'inauguration.jpg', "Inauguration of Dr. Shilpa Shetty's Dental Clinic" ),
	'gallery'      => array(
		dssdc_seed_media( 'gallery-dental-chair.jpg', 'Dental treatment chair at the clinic' ),
		dssdc_seed_media( 'gallery-guest-speech.jpg', 'Guest speaking at the clinic inauguration' ),
		dssdc_seed_media( 'gallery-imaging.jpg', 'Patient at the dental imaging unit' ),
		dssdc_seed_media( 'gallery-consultation-room.jpg', 'Consultation room at the clinic' ),
	),
);

$dssdc_crops = array(
	array( $dssdc_media['inauguration'], 114.69, 62.13, 50.17, 121.96, 61.6, 50 ),
	array( $dssdc_media['gallery'][0], 108.69, 59.57, 49.94, '', '', '' ),
	array( $dssdc_media['gallery'][1], 121.17, 49.9, 67.25, '', '', '' ),
	array( $dssdc_media['gallery'][2], 100.03, 50, 64.55, '', '', '' ),
	array( $dssdc_media['gallery'][3], 115.03, 38.56, 99.07, '', '', '' ),
	array( $dssdc_media['service'], 110.3, 50, 34.99, '', '', 40.37 ),
);

foreach ( $dssdc_crops as $dssdc_crop ) {
	$dssdc_crop_fields = array( 'crop_zoom', 'crop_focus_x', 'crop_focus_y', 'crop_zoom_mobile', 'crop_focus_x_mobile', 'crop_focus_y_mobile' );

	foreach ( $dssdc_crop_fields as $dssdc_index => $dssdc_crop_field ) {
		update_field( 'field_dssdc_' . $dssdc_crop_field, $dssdc_crop[ $dssdc_index + 1 ], $dssdc_crop[0] );
	}
}

$dssdc_options = array(
	'clinic_name'         => "Dr.Shilpa Shetty's Dental Clinic",
	'phone'               => '076768 59180',
	'whatsapp_number'     => '917676859180',
	'whatsapp_message'    => "Hello, I would like to book an appointment at Dr. Shilpa Shetty's Dental Clinic.",
	'address_full'        => '214,16th Main Road, 37th Cross Rd, 4th T Block East, Jayanagar, Bengaluru, Karnataka 560041',
	'address_short'       => '4th T Block East, Jayanagar...',
	'maps_url'            => 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( "Dr. Shilpa Shetty's Dental Clinic, 214, 16th Main Road, 37th Cross Rd, 4th T Block East, Jayanagar, Bengaluru, Karnataka 560041" ),
	'opening_days'        => 'Mon - Sat',
	'opening_hours'       => "9:30 AM - 1:30 PM\n4:00 PM - 8:30 PM",
	'closed_text'         => 'Sunday : Closed',
	'copyright_text'      => '© Dr.Shilpa Shetty’s Dental Clinic. All rights reserved.',
	'social_whatsapp'     => 'https://wa.me/917676859180',
	'google_rating'       => 5,
	'google_review_count' => 208,
	'google_reviews_url'  => 'https://share.google/WMsO2rIlFvTckNw3a',
);

foreach ( $dssdc_options as $dssdc_name => $dssdc_value ) {
	update_field( 'field_dssdc_' . $dssdc_name, $dssdc_value, 'option' );
}

$dssdc_services = array(
	array(
		'name'   => 'General Dentistry',
		'image'  => $dssdc_media['service'],
		'points' => "Dental consultation and check-ups\nTooth-coloured fillings\nScaling and polishing\nTooth extractions\nRoot canal treatment\nGum disease treatment",
	),
);

foreach ( array( 'Dental Implants', 'Cosmetic Dentistry', 'Orthodontic Treatment', 'Prosthodontic Dentistry', "Children's Dentistry", 'Oral Surgery', 'Preventive Dentistry', 'Advanced Dental Imaging & Diagnostics' ) as $dssdc_name ) {
	$dssdc_services[] = array(
		'name'   => $dssdc_name,
		'image'  => '',
		'points' => '',
	);
}

$dssdc_home_fields = array(
	'hero_heading'               => 'We Believe in Treating What Is Necessary, Not Selling What Is Unnecessary',
	'hero_subtext'               => 'Ethical Dentistry. Exceptional Hygiene. Personalised Care',
	'hero_book_label'            => 'Book your Appointment',
	'hero_services_label'        => 'Our services',
	'hero_services_label_mobile' => 'Check our services',
	'hero_image'                 => $dssdc_media['hero'],
	'doctor_photo'               => $dssdc_media['doctor'],
	'doctor_name'                => 'Dr. Shilpa Shetty',
	'doctor_title'               => 'Prosthodontist',
	'doctor_start_year'          => 2009,
	'doctor_experience_text'     => '{years}+ Years of Clinical Experience (as of {year})',
	'doctor_bio'                 => 'Dr. Shilpa Shetty is committed to providing ethical, transparent and patient-centred dental care. Her approach is guided by the belief that every patient deserves honest advice, appropriate treatment and the highest standards of clinical hygiene.',
	'principle_title'            => 'Her Guiding Principle',
	'principle_text'             => "Ethical dentistry, complete transparency\nand patient well-being above everything else.",
	'doctor_accordion'           => array(
		array(
			'title' => 'Strict Hygiene & Sterilisation',
			'text'  => 'Maintains high standards of clinical hygiene and infection control. All reusable dental instruments undergo appropriate sterilisation before every patient treatment.',
		),
		array(
			'title' => 'No Unnecessary Treatments',
			'text'  => '',
		),
		array(
			'title' => 'Independent Clinical Decisions',
			'text'  => '',
		),
		array(
			'title' => 'Ethical & Patient-Centred Care',
			'text'  => '',
		),
		array(
			'title' => 'Informed Patient Consent',
			'text'  => '',
		),
	),
	'services_heading'           => 'Our Services',
	'services'                   => $dssdc_services,
	'services_button_label'      => 'Book your Appointment',
	'reviews_heading'            => 'Client Reviews',
	'reviews'                    => array(
		array(
			'name'   => 'Aashika Beemaraj',
			'rating' => 5,
			'text'   => 'Doctor and staff are very polite. The clinic is very hygienic. Doctor explains the procedure and process very calmly. You can ask your queries and she explains tem in a very poised way.',
		),
		array(
			'name'   => 'Tarun R',
			'rating' => 5,
			'text'   => 'Great experience at the clinic. The dentist was professional and the treatment was comfortable. Highly recommended!',
		),
		array(
			'name'   => 'Chandru Manjushree',
			'rating' => 5,
			'text'   => 'Very Good Hospitality for this clinic, Dr. Shilpa Madam was so professional and kind and the staff was also very friendly. I highly recommended to this clinic any kind of dental issues...',
		),
	),
	'reviews_button_label'       => 'View more',
	'gallery_featured_image'     => $dssdc_media['inauguration'],
	'gallery_caption_line_1'     => 'Inauguration',
	'gallery_caption_line_2'     => 'Adv. Designation',
	'gallery_images'             => $dssdc_media['gallery'],
	'booking_heading'            => 'Book an appointment',
	'booking_call_title'         => 'Call to the Clinic',
	'booking_whatsapp_title'     => 'Message on Whatsapp',
	'booking_direction_title'    => 'Get Direction',
);

foreach ( $dssdc_home_fields as $dssdc_name => $dssdc_value ) {
	update_field( 'field_dssdc_' . $dssdc_name, $dssdc_value, $dssdc_home_id );
}

WP_CLI::success( 'Homepage (ID ' . $dssdc_home_id . ') and Clinic Settings filled.' );
