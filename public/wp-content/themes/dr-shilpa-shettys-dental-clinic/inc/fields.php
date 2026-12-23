<?php
/**
 * Secure Custom Fields: Clinic Settings options page and Homepage field groups.
 *
 * @package DrShilpaShettysDentalClinic
 * @author  Ananthakrishnan A <ananthakrishnan.ajayan@gmail.com>
 */

defined( 'ABSPATH' ) || exit;

/**
 * Builds a field definition with a namespaced key.
 *
 * @author Ananthakrishnan A <ananthakrishnan.ajayan@gmail.com>
 *
 * @param string               $name  Field name.
 * @param string               $label Field label.
 * @param string               $type  Field type.
 * @param array<string, mixed> $args  Extra field settings.
 * @return array<string, mixed> Field definition.
 */
function dssdc_field( $name, $label, $type = 'text', $args = array() ) {
	return array_merge(
		array(
			'key'   => 'field_dssdc_' . $name,
			'name'  => $name,
			'label' => $label,
			'type'  => $type,
		),
		$args
	);
}

/**
 * Builds a tab field used to group fields on the edit screen.
 *
 * @author Ananthakrishnan A <ananthakrishnan.ajayan@gmail.com>
 *
 * @param string $slug  Unique tab slug.
 * @param string $label Tab label.
 * @return array<string, mixed> Tab definition.
 */
function dssdc_tab( $slug, $label ) {
	return array(
		'key'       => 'field_dssdc_tab_' . $slug,
		'label'     => $label,
		'type'      => 'tab',
		'placement' => 'top',
	);
}

/**
 * Registers the Clinic Settings options page.
 *
 * @author Ananthakrishnan A <ananthakrishnan.ajayan@gmail.com>
 *
 * @return void
 */
function dssdc_register_options_page() {
	if ( ! function_exists( 'acf_add_options_page' ) ) {
		return;
	}

	acf_add_options_page(
		array(
			'page_title' => __( 'Clinic Settings', 'dr-shilpa-shettys-dental-clinic' ),
			'menu_title' => __( 'Clinic Settings', 'dr-shilpa-shettys-dental-clinic' ),
			'menu_slug'  => 'dssdc-clinic-settings',
			'capability' => 'edit_pages',
			'icon_url'   => 'dashicons-admin-generic',
			'position'   => 3,
			'redirect'   => false,
		)
	);
}
add_action( 'acf/init', 'dssdc_register_options_page' );

/**
 * Registers the Clinic Settings, Homepage and Photo crop field groups.
 *
 * @author Ananthakrishnan A <ananthakrishnan.ajayan@gmail.com>
 *
 * @return void
 */
function dssdc_register_field_groups() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group(
		array(
			'key'      => 'group_dssdc_clinic_settings',
			'title'    => __( 'Clinic Settings', 'dr-shilpa-shettys-dental-clinic' ),
			'location' => array(
				array(
					array(
						'param'    => 'options_page',
						'operator' => '==',
						'value'    => 'dssdc-clinic-settings',
					),
				),
			),
			'fields'   => array(
				dssdc_tab( 'contact', __( 'Contact', 'dr-shilpa-shettys-dental-clinic' ) ),
				dssdc_field( 'clinic_name', __( 'Clinic name', 'dr-shilpa-shettys-dental-clinic' ), 'text', array( 'required' => 1 ) ),
				dssdc_field(
					'phone',
					__( 'Phone number', 'dr-shilpa-shettys-dental-clinic' ),
					'text',
					array( 'instructions' => __( 'Shown on the site and used for the Call buttons, e.g. 076768 59180.', 'dr-shilpa-shettys-dental-clinic' ) )
				),
				dssdc_field(
					'whatsapp_number',
					__( 'WhatsApp number', 'dr-shilpa-shettys-dental-clinic' ),
					'text',
					array( 'instructions' => __( 'With country code and no plus sign, e.g. 917676859180.', 'dr-shilpa-shettys-dental-clinic' ) )
				),
				dssdc_field(
					'whatsapp_message',
					__( 'WhatsApp booking message', 'dr-shilpa-shettys-dental-clinic' ),
					'textarea',
					array(
						'rows'         => 3,
						'instructions' => __( 'Pre-filled in WhatsApp when a visitor taps any Book button.', 'dr-shilpa-shettys-dental-clinic' ),
					)
				),
				dssdc_field( 'address_full', __( 'Address (full)', 'dr-shilpa-shettys-dental-clinic' ), 'textarea', array( 'rows' => 3 ) ),
				dssdc_field(
					'address_short',
					__( 'Address (short)', 'dr-shilpa-shettys-dental-clinic' ),
					'text',
					array( 'instructions' => __( 'Shown on the Get Direction card.', 'dr-shilpa-shettys-dental-clinic' ) )
				),
				dssdc_field( 'maps_url', __( 'Google Maps link', 'dr-shilpa-shettys-dental-clinic' ), 'url' ),

				dssdc_tab( 'hours', __( 'Opening hours', 'dr-shilpa-shettys-dental-clinic' ) ),
				dssdc_field( 'opening_days', __( 'Opening days', 'dr-shilpa-shettys-dental-clinic' ) ),
				dssdc_field(
					'opening_hours',
					__( 'Opening hours', 'dr-shilpa-shettys-dental-clinic' ),
					'textarea',
					array(
						'rows'         => 3,
						'instructions' => __( 'One time range per line.', 'dr-shilpa-shettys-dental-clinic' ),
					)
				),
				dssdc_field( 'closed_text', __( 'Closed day text', 'dr-shilpa-shettys-dental-clinic' ) ),
				dssdc_field( 'copyright_text', __( 'Copyright text', 'dr-shilpa-shettys-dental-clinic' ) ),

				dssdc_tab( 'social', __( 'Social links', 'dr-shilpa-shettys-dental-clinic' ) ),
				dssdc_field( 'social_facebook', __( 'Facebook', 'dr-shilpa-shettys-dental-clinic' ), 'url' ),
				dssdc_field( 'social_instagram', __( 'Instagram', 'dr-shilpa-shettys-dental-clinic' ), 'url' ),
				dssdc_field( 'social_youtube', __( 'YouTube', 'dr-shilpa-shettys-dental-clinic' ), 'url' ),
				dssdc_field( 'social_whatsapp', __( 'WhatsApp', 'dr-shilpa-shettys-dental-clinic' ), 'url' ),

				dssdc_tab( 'google', __( 'Google reviews', 'dr-shilpa-shettys-dental-clinic' ) ),
				dssdc_field(
					'google_rating',
					__( 'Google rating', 'dr-shilpa-shettys-dental-clinic' ),
					'number',
					array(
						'min'          => 1,
						'max'          => 5,
						'step'         => 0.1,
						'instructions' => __( 'The overall rating on the clinic\'s Google page, e.g. 4.9. Leave empty to hide the rating badges.', 'dr-shilpa-shettys-dental-clinic' ),
					)
				),
				dssdc_field(
					'google_review_count',
					__( 'Number of Google reviews', 'dr-shilpa-shettys-dental-clinic' ),
					'number',
					array(
						'min'  => 0,
						'step' => 1,
					)
				),
				dssdc_field(
					'google_reviews_url',
					__( 'Google reviews link', 'dr-shilpa-shettys-dental-clinic' ),
					'url',
					array( 'instructions' => __( 'Opened by the View more button and the rating badges.', 'dr-shilpa-shettys-dental-clinic' ) )
				),
			),
		)
	);

	acf_add_local_field_group(
		array(
			'key'            => 'group_dssdc_homepage',
			'title'          => __( 'Homepage', 'dr-shilpa-shettys-dental-clinic' ),
			'position'       => 'acf_after_title',
			'style'          => 'seamless',
			'hide_on_screen' => array( 'the_content', 'excerpt', 'discussion', 'comments', 'revisions', 'slug', 'author', 'format', 'featured_image', 'categories', 'tags', 'send-trackbacks' ),
			'location'       => array(
				array(
					array(
						'param'    => 'page_type',
						'operator' => '==',
						'value'    => 'front_page',
					),
				),
			),
			'fields'         => array(
				dssdc_tab( 'hero', __( 'Hero', 'dr-shilpa-shettys-dental-clinic' ) ),
				dssdc_field( 'hero_heading', __( 'Heading', 'dr-shilpa-shettys-dental-clinic' ), 'textarea', array( 'rows' => 2 ) ),
				dssdc_field( 'hero_subtext', __( 'Sub-text', 'dr-shilpa-shettys-dental-clinic' ), 'textarea', array( 'rows' => 2 ) ),
				dssdc_field( 'hero_book_label', __( 'Book button label', 'dr-shilpa-shettys-dental-clinic' ) ),
				dssdc_field( 'hero_services_label', __( 'Services button label (desktop)', 'dr-shilpa-shettys-dental-clinic' ) ),
				dssdc_field( 'hero_services_label_mobile', __( 'Services button label (mobile)', 'dr-shilpa-shettys-dental-clinic' ) ),
				dssdc_field(
					'hero_image',
					__( 'Hero image', 'dr-shilpa-shettys-dental-clinic' ),
					'image',
					array(
						'return_format' => 'id',
						'preview_size'  => 'medium',
					)
				),

				dssdc_tab( 'doctor', __( 'Doctor', 'dr-shilpa-shettys-dental-clinic' ) ),
				dssdc_field(
					'doctor_photo',
					__( 'Photo', 'dr-shilpa-shettys-dental-clinic' ),
					'image',
					array(
						'return_format' => 'id',
						'preview_size'  => 'medium',
						'instructions'  => __( 'Portrait with a transparent background works best.', 'dr-shilpa-shettys-dental-clinic' ),
					)
				),
				dssdc_field( 'doctor_name', __( 'Name', 'dr-shilpa-shettys-dental-clinic' ) ),
				dssdc_field( 'doctor_title', __( 'Title', 'dr-shilpa-shettys-dental-clinic' ) ),
				dssdc_field(
					'doctor_start_year',
					__( 'Practice start year', 'dr-shilpa-shettys-dental-clinic' ),
					'number',
					array(
						'min'          => 1950,
						'max'          => 2100,
						'instructions' => __( 'Years of experience are calculated from this year.', 'dr-shilpa-shettys-dental-clinic' ),
					)
				),
				dssdc_field(
					'doctor_experience_text',
					__( 'Experience text', 'dr-shilpa-shettys-dental-clinic' ),
					'text',
					array( 'instructions' => __( '{years} is replaced with the years of experience and {year} with the current year.', 'dr-shilpa-shettys-dental-clinic' ) )
				),
				dssdc_field( 'doctor_bio', __( 'Bio', 'dr-shilpa-shettys-dental-clinic' ), 'textarea', array( 'rows' => 4 ) ),
				dssdc_field( 'principle_title', __( 'Guiding principle title', 'dr-shilpa-shettys-dental-clinic' ) ),
				dssdc_field(
					'principle_text',
					__( 'Guiding principle text', 'dr-shilpa-shettys-dental-clinic' ),
					'textarea',
					array(
						'rows'         => 3,
						'instructions' => __( 'A new line starts a new line on desktop only; on mobile the text flows.', 'dr-shilpa-shettys-dental-clinic' ),
					)
				),
				dssdc_field(
					'doctor_accordion',
					__( 'Accordion', 'dr-shilpa-shettys-dental-clinic' ),
					'repeater',
					array(
						'layout'       => 'block',
						'button_label' => __( 'Add item', 'dr-shilpa-shettys-dental-clinic' ),
						'sub_fields'   => array(
							dssdc_field( 'title', __( 'Title', 'dr-shilpa-shettys-dental-clinic' ) ),
							dssdc_field( 'text', __( 'Text', 'dr-shilpa-shettys-dental-clinic' ), 'textarea', array( 'rows' => 3 ) ),
						),
					)
				),

				dssdc_tab( 'services', __( 'Services', 'dr-shilpa-shettys-dental-clinic' ) ),
				dssdc_field( 'services_heading', __( 'Section heading', 'dr-shilpa-shettys-dental-clinic' ) ),
				dssdc_field(
					'services',
					__( 'Services', 'dr-shilpa-shettys-dental-clinic' ),
					'repeater',
					array(
						'layout'       => 'block',
						'button_label' => __( 'Add service', 'dr-shilpa-shettys-dental-clinic' ),
						'sub_fields'   => array(
							dssdc_field( 'name', __( 'Name', 'dr-shilpa-shettys-dental-clinic' ) ),
							dssdc_field(
								'image',
								__( 'Image', 'dr-shilpa-shettys-dental-clinic' ),
								'image',
								array(
									'return_format' => 'id',
									'preview_size'  => 'thumbnail',
								)
							),
							dssdc_field(
								'points',
								__( 'Bullet list', 'dr-shilpa-shettys-dental-clinic' ),
								'textarea',
								array(
									'rows'         => 6,
									'instructions' => __( 'One point per line.', 'dr-shilpa-shettys-dental-clinic' ),
								)
							),
						),
					)
				),
				dssdc_field( 'services_button_label', __( 'Book button label', 'dr-shilpa-shettys-dental-clinic' ) ),

				dssdc_tab( 'reviews', __( 'Reviews', 'dr-shilpa-shettys-dental-clinic' ) ),
				dssdc_field( 'reviews_heading', __( 'Section heading', 'dr-shilpa-shettys-dental-clinic' ) ),
				dssdc_field(
					'reviews',
					__( 'Reviews', 'dr-shilpa-shettys-dental-clinic' ),
					'repeater',
					array(
						'layout'       => 'block',
						'button_label' => __( 'Add review', 'dr-shilpa-shettys-dental-clinic' ),
						'instructions' => __( 'Copy reviews from the clinic\'s Google page. Drag to change the order. The section is hidden when there are no reviews.', 'dr-shilpa-shettys-dental-clinic' ),
						'sub_fields'   => array(
							dssdc_field( 'name', __( 'Name', 'dr-shilpa-shettys-dental-clinic' ), 'text', array( 'required' => 1 ) ),
							dssdc_field(
								'rating',
								__( 'Stars', 'dr-shilpa-shettys-dental-clinic' ),
								'select',
								array(
									'choices'       => array(
										5 => '★★★★★',
										4 => '★★★★',
										3 => '★★★',
										2 => '★★',
										1 => '★',
									),
									'default_value' => 5,
									'return_format' => 'value',
								)
							),
							dssdc_field(
								'text',
								__( 'Review', 'dr-shilpa-shettys-dental-clinic' ),
								'textarea',
								array(
									'rows'     => 4,
									'required' => 1,
								)
							),
						),
					)
				),
				dssdc_field(
					'reviews_button_label',
					__( 'Button label', 'dr-shilpa-shettys-dental-clinic' ),
					'text',
					array( 'instructions' => __( 'The button opens the Google reviews link from Clinic Settings.', 'dr-shilpa-shettys-dental-clinic' ) )
				),

				dssdc_tab( 'gallery', __( 'Gallery', 'dr-shilpa-shettys-dental-clinic' ) ),
				dssdc_field(
					'gallery_featured_image',
					__( 'Featured photo (left)', 'dr-shilpa-shettys-dental-clinic' ),
					'image',
					array(
						'return_format' => 'id',
						'preview_size'  => 'medium',
					)
				),
				dssdc_field( 'gallery_caption_line_1', __( 'Caption line 1', 'dr-shilpa-shettys-dental-clinic' ) ),
				dssdc_field( 'gallery_caption_line_2', __( 'Caption line 2', 'dr-shilpa-shettys-dental-clinic' ) ),
				dssdc_field(
					'gallery_images',
					__( 'Gallery photos (right)', 'dr-shilpa-shettys-dental-clinic' ),
					'gallery',
					array(
						'return_format' => 'id',
						'preview_size'  => 'thumbnail',
						'instructions'  => __( 'Shown four at a time and slide automatically.', 'dr-shilpa-shettys-dental-clinic' ),
					)
				),

				dssdc_tab( 'booking', __( 'Book an appointment', 'dr-shilpa-shettys-dental-clinic' ) ),
				dssdc_field( 'booking_heading', __( 'Section heading', 'dr-shilpa-shettys-dental-clinic' ) ),
				dssdc_field( 'booking_call_title', __( 'Call card title', 'dr-shilpa-shettys-dental-clinic' ) ),
				dssdc_field( 'booking_whatsapp_title', __( 'WhatsApp card title', 'dr-shilpa-shettys-dental-clinic' ) ),
				dssdc_field( 'booking_direction_title', __( 'Direction card title', 'dr-shilpa-shettys-dental-clinic' ) ),
			),
		)
	);

	$dssdc_percent = array(
		'min'     => 0,
		'max'     => 100,
		'step'    => 0.01,
		'append'  => '%',
		'wrapper' => array( 'width' => 33 ),
	);
	$dssdc_zoom    = array(
		'min'     => 100,
		'max'     => 400,
		'step'    => 0.01,
		'append'  => '%',
		'wrapper' => array( 'width' => 33 ),
	);

	acf_add_local_field_group(
		array(
			'key'      => 'group_dssdc_photo_crop',
			'title'    => __( 'Photo crop', 'dr-shilpa-shettys-dental-clinic' ),
			'location' => array(
				array(
					array(
						'param'    => 'attachment',
						'operator' => '==',
						'value'    => 'image',
					),
				),
			),
			'fields'   => array(
				dssdc_field(
					'crop_zoom',
					__( 'Zoom', 'dr-shilpa-shettys-dental-clinic' ),
					'number',
					array_merge(
						$dssdc_zoom,
						array( 'instructions' => __( 'Used by gallery and service photos. 100% fills the frame; higher zooms in.', 'dr-shilpa-shettys-dental-clinic' ) )
					)
				),
				dssdc_field( 'crop_focus_x', __( 'Focus left to right', 'dr-shilpa-shettys-dental-clinic' ), 'number', $dssdc_percent ),
				dssdc_field( 'crop_focus_y', __( 'Focus top to bottom', 'dr-shilpa-shettys-dental-clinic' ), 'number', $dssdc_percent ),
				dssdc_field(
					'crop_zoom_mobile',
					__( 'Zoom on mobile', 'dr-shilpa-shettys-dental-clinic' ),
					'number',
					array_merge(
						$dssdc_zoom,
						array( 'instructions' => __( 'Leave the mobile fields empty to use the values above.', 'dr-shilpa-shettys-dental-clinic' ) )
					)
				),
				dssdc_field( 'crop_focus_x_mobile', __( 'Focus left to right on mobile', 'dr-shilpa-shettys-dental-clinic' ), 'number', $dssdc_percent ),
				dssdc_field( 'crop_focus_y_mobile', __( 'Focus top to bottom on mobile', 'dr-shilpa-shettys-dental-clinic' ), 'number', $dssdc_percent ),
			),
		)
	);
}
add_action( 'acf/init', 'dssdc_register_field_groups' );
