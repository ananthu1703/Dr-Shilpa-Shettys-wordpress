<?php
/**
 * Template helpers: field access, contact links and small markup builders.
 *
 * @package DrShilpaShettysDentalClinic
 * @author  Ananthakrishnan A <ananthakrishnan.ajayan@gmail.com>
 */

defined( 'ABSPATH' ) || exit;

/**
 * Returns a value from the Clinic Settings options page.
 *
 * @author Ananthakrishnan A <ananthakrishnan.ajayan@gmail.com>
 *
 * @param string $name Field name.
 * @return mixed Field value, or an empty string when unavailable.
 */
function dssdc_setting( $name ) {
	if ( ! function_exists( 'get_field' ) ) {
		return '';
	}

	$value = get_field( $name, 'option' );

	return null === $value ? '' : $value;
}

/**
 * Returns a value from the Homepage fields (the static front page).
 *
 * @author Ananthakrishnan A <ananthakrishnan.ajayan@gmail.com>
 *
 * @param string $name Field name.
 * @return mixed Field value, or an empty string when unavailable.
 */
function dssdc_home( $name ) {
	$front_page_id = (int) get_option( 'page_on_front' );

	if ( ! $front_page_id || ! function_exists( 'get_field' ) ) {
		return '';
	}

	$value = get_field( $name, $front_page_id );

	return null === $value ? '' : $value;
}

/**
 * Builds the tel: link for the clinic phone number.
 *
 * @author Ananthakrishnan A <ananthakrishnan.ajayan@gmail.com>
 *
 * @return string Link, or an empty string when no number is set.
 */
function dssdc_tel_url() {
	$digits = preg_replace( '/[^0-9+]/', '', (string) dssdc_setting( 'phone' ) );

	return $digits ? 'tel:' . $digits : '';
}

/**
 * Builds the wa.me link, optionally with the booking message pre-filled.
 *
 * @author Ananthakrishnan A <ananthakrishnan.ajayan@gmail.com>
 *
 * @param bool $with_message Whether to add the booking message from Clinic Settings.
 * @return string Link, or an empty string when no WhatsApp number is set.
 */
function dssdc_whatsapp_url( $with_message = true ) {
	$digits = preg_replace( '/\D/', '', (string) dssdc_setting( 'whatsapp_number' ) );

	if ( ! $digits ) {
		return '';
	}

	$url     = 'https://wa.me/' . $digits;
	$message = trim( (string) dssdc_setting( 'whatsapp_message' ) );

	if ( $with_message && $message ) {
		$url .= '?text=' . rawurlencode( $message );
	}

	return $url;
}

/**
 * Formats the WhatsApp number for display in the local Indian style (e.g. 076768 59180).
 *
 * @author Ananthakrishnan A <ananthakrishnan.ajayan@gmail.com>
 *
 * @return string Display number.
 */
function dssdc_whatsapp_display() {
	$digits = preg_replace( '/\D/', '', (string) dssdc_setting( 'whatsapp_number' ) );

	if ( 12 === strlen( $digits ) && str_starts_with( $digits, '91' ) ) {
		$local = '0' . substr( $digits, 2 );

		return substr( $local, 0, 6 ) . ' ' . substr( $local, 6 );
	}

	return $digits;
}

/**
 * Builds the inline CSS variables that crop a photo as set in its Photo crop fields.
 *
 * The values reproduce the Figma crops: object-position and transform-origin
 * use the focus point, and the image is scaled from there by the zoom.
 *
 * @author Ananthakrishnan A <ananthakrishnan.ajayan@gmail.com>
 *
 * @param int $attachment_id Image attachment ID.
 * @return string CSS declarations for a style attribute, or an empty string.
 */
function dssdc_crop_style( $attachment_id ) {
	if ( ! function_exists( 'get_field' ) ) {
		return '';
	}

	$fields = array(
		'--dssdc-zoom'   => 'crop_zoom',
		'--dssdc-fx'     => 'crop_focus_x',
		'--dssdc-fy'     => 'crop_focus_y',
		'--dssdc-zoom-m' => 'crop_zoom_mobile',
		'--dssdc-fx-m'   => 'crop_focus_x_mobile',
		'--dssdc-fy-m'   => 'crop_focus_y_mobile',
	);
	$style  = '';

	foreach ( $fields as $property => $field ) {
		$value = get_field( $field, $attachment_id );

		if ( ! is_numeric( $value ) ) {
			continue;
		}

		$is_zoom = str_starts_with( $field, 'crop_zoom' );
		$style  .= $property . ':' . ( $is_zoom ? round( $value / 100, 4 ) : round( $value, 2 ) . '%' ) . ';';
	}

	return $style;
}

/**
 * Splits multi-line text into trimmed, non-empty lines.
 *
 * @author Ananthakrishnan A <ananthakrishnan.ajayan@gmail.com>
 *
 * @param string $text Text with one item per line.
 * @return string[] Lines.
 */
function dssdc_lines( $text ) {
	return array_values( array_filter( array_map( 'trim', preg_split( '/\R/', (string) $text ) ) ) );
}

/**
 * Builds the doctor's experience line from the practice start year.
 *
 * The text field may contain {years} and {year}, which are replaced with the
 * completed years of practice and the current year.
 *
 * @author Ananthakrishnan A <ananthakrishnan.ajayan@gmail.com>
 *
 * @return string Experience text.
 */
function dssdc_experience_text() {
	$template   = (string) dssdc_home( 'doctor_experience_text' );
	$start_year = (int) dssdc_home( 'doctor_start_year' );
	$this_year  = (int) wp_date( 'Y' );
	$years      = $start_year ? max( 0, $this_year - $start_year ) : 0;

	return strtr(
		$template,
		array(
			'{years}' => number_format_i18n( $years ),
			'{year}'  => (string) $this_year,
		)
	);
}

/**
 * Returns the URL of a file in the theme assets folder.
 *
 * @author Ananthakrishnan A <ananthakrishnan.ajayan@gmail.com>
 *
 * @param string $path Path relative to assets/.
 * @return string URL.
 */
function dssdc_asset( $path ) {
	return DSSDC_URI . '/assets/' . ltrim( $path, '/' );
}

/**
 * Prints a decorative icon image from assets/icons.
 *
 * @author Ananthakrishnan A <ananthakrishnan.ajayan@gmail.com>
 *
 * @param string $file   File name inside assets/icons.
 * @param int    $width  Intrinsic width in pixels.
 * @param int    $height Intrinsic height in pixels.
 * @param string $css_class Optional CSS class.
 * @return void
 */
function dssdc_icon( $file, $width, $height, $css_class = '' ) {
	printf(
		'<img src="%1$s" width="%2$d" height="%3$d" alt=""%4$s decoding="async">',
		esc_url( dssdc_asset( 'icons/' . $file ) ),
		(int) $width,
		(int) $height,
		$css_class ? ' class="' . esc_attr( $css_class ) . '"' : ''
	);
}

/**
 * Prints the clinic logo (circular badge and name).
 *
 * @author Ananthakrishnan A <ananthakrishnan.ajayan@gmail.com>
 *
 * @param string $context Either "header" or "footer".
 * @return void
 */
function dssdc_logo( $context ) {
	$name = (string) dssdc_setting( 'clinic_name' );
	?>
	<a class="dssdc-logo dssdc-logo--<?php echo esc_attr( $context ); ?>" href="<?php echo esc_url( home_url( '/' ) ); ?>">
		<span class="dssdc-logo__mark">
			<img src="<?php echo esc_url( dssdc_asset( 'images/logo.png' ) ); ?>" width="507" height="609" alt="" decoding="async">
		</span>
		<span class="dssdc-logo__name"><?php echo esc_html( $name ); ?></span>
	</a>
	<?php
}

/**
 * Returns the in-page navigation items.
 *
 * @author Ananthakrishnan A <ananthakrishnan.ajayan@gmail.com>
 *
 * @return array<string, string> Map of section anchor to label.
 */
function dssdc_nav_items() {
	return array(
		'doctor'       => __( 'Doctor', 'dr-shilpa-shettys-dental-clinic' ),
		'services'     => __( 'Services', 'dr-shilpa-shettys-dental-clinic' ),
		'testimonials' => __( 'Testimonials', 'dr-shilpa-shettys-dental-clinic' ),
		'gallery'      => __( 'Gallery', 'dr-shilpa-shettys-dental-clinic' ),
		'contact'      => __( 'Contact', 'dr-shilpa-shettys-dental-clinic' ),
	);
}

/**
 * Prints the social media links set in Clinic Settings.
 *
 * @author Ananthakrishnan A <ananthakrishnan.ajayan@gmail.com>
 *
 * @param string[] $networks Network keys to print, in order.
 * @param string   $css_class CSS class for the list.
 * @return void
 */
function dssdc_social_links( $networks, $css_class ) {
	$labels = array(
		'facebook'  => __( 'Facebook', 'dr-shilpa-shettys-dental-clinic' ),
		'instagram' => __( 'Instagram', 'dr-shilpa-shettys-dental-clinic' ),
		'youtube'   => __( 'YouTube', 'dr-shilpa-shettys-dental-clinic' ),
		'whatsapp'  => __( 'Whatsapp', 'dr-shilpa-shettys-dental-clinic' ),
	);

	$items = array();

	foreach ( $networks as $network ) {
		$url = (string) dssdc_setting( 'social_' . $network );

		if ( $url && isset( $labels[ $network ] ) ) {
			$items[ $network ] = $url;
		}
	}

	if ( ! $items ) {
		return;
	}
	?>
	<ul class="<?php echo esc_attr( $css_class ); ?>">
		<?php foreach ( $items as $network => $url ) : ?>
			<li><a class="dssdc-pill" href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $labels[ $network ] ); ?></a></li>
		<?php endforeach; ?>
	</ul>
	<?php
}

/**
 * Prints the "Check Location Map" pill with the map thumbnail.
 *
 * @author Ananthakrishnan A <ananthakrishnan.ajayan@gmail.com>
 *
 * @param string $variant Either "dark" (footer) or "light" (mobile menu).
 * @return void
 */
function dssdc_map_link( $variant ) {
	$url = (string) dssdc_setting( 'maps_url' );

	if ( ! $url ) {
		return;
	}
	?>
	<a class="dssdc-map-link dssdc-map-link--<?php echo esc_attr( $variant ); ?>" href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener">
		<span class="dssdc-pill"><?php esc_html_e( 'Check Location Map', 'dr-shilpa-shettys-dental-clinic' ); ?></span>
		<img class="dssdc-map-link__thumb" src="<?php echo esc_url( dssdc_asset( 'images/map-thumb.png' ) ); ?>" width="80" height="80" alt="" loading="lazy" decoding="async">
	</a>
	<?php
}
