<?php
/**
 * Live Google rating and reviews from the Places API (New), fetched on the server.
 *
 * The API key never reaches the browser. A successful response is cached in a
 * transient for 24 hours and also kept as the "last good" copy, which is shown
 * when the key or Place ID is missing or the API call fails.
 *
 * @package DrShilpaShettysDentalClinic
 * @author  Ananthakrishnan A <ananthakrishnan.ajayan@gmail.com>
 */

defined( 'ABSPATH' ) || exit;

const DSSDC_REVIEWS_TRANSIENT = 'dssdc_google_place';
const DSSDC_REVIEWS_LAST_GOOD = 'dssdc_google_place_last_good';

/**
 * Returns the clinic's Google rating data, from cache when possible.
 *
 * @author Ananthakrishnan A <ananthakrishnan.ajayan@gmail.com>
 *
 * @return array{rating: float, count: int, maps_uri: string, reviews: array<int, array<string, mixed>>}|null
 *         Place data, or null when nothing has ever been fetched.
 */
function dssdc_google_place() {
	static $place = false;

	if ( false !== $place ) {
		return $place;
	}

	$cached = get_transient( DSSDC_REVIEWS_TRANSIENT );

	if ( false === $cached ) {
		$fresh = dssdc_fetch_google_place();

		if ( $fresh ) {
			update_option( DSSDC_REVIEWS_LAST_GOOD, $fresh, false );
		}

		$cached = $fresh ? $fresh : get_option( DSSDC_REVIEWS_LAST_GOOD, array() );
		set_transient( DSSDC_REVIEWS_TRANSIENT, $cached, DAY_IN_SECONDS );
	}

	$place = ( is_array( $cached ) && ! empty( $cached['count'] ) ) ? $cached : null;

	return $place;
}

/**
 * Calls Place Details (New) and normalises the response.
 *
 * @author Ananthakrishnan A <ananthakrishnan.ajayan@gmail.com>
 *
 * @return array<string, mixed>|null Normalised place data, or null on any failure.
 */
function dssdc_fetch_google_place() {
	$api_key  = trim( (string) dssdc_setting( 'google_api_key' ) );
	$place_id = trim( (string) dssdc_setting( 'google_place_id' ) );

	if ( ! $api_key || ! $place_id ) {
		return null;
	}

	$response = wp_remote_get(
		'https://places.googleapis.com/v1/places/' . rawurlencode( $place_id ),
		array(
			'timeout' => 8,
			'headers' => array(
				'X-Goog-Api-Key'   => $api_key,
				'X-Goog-FieldMask' => 'rating,userRatingCount,googleMapsUri,reviews',
			),
		)
	);

	if ( is_wp_error( $response ) || 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
		return null;
	}

	$body = json_decode( wp_remote_retrieve_body( $response ), true );

	if ( ! is_array( $body ) || empty( $body['userRatingCount'] ) ) {
		return null;
	}

	$reviews = array();

	foreach ( (array) ( $body['reviews'] ?? array() ) as $review ) {
		$text = $review['text']['text'] ?? ( $review['originalText']['text'] ?? '' );

		if ( '' === trim( (string) $text ) ) {
			continue;
		}

		$reviews[] = array(
			'rating'     => (int) ( $review['rating'] ?? 0 ),
			'text'       => sanitize_textarea_field( $text ),
			'author'     => sanitize_text_field( $review['authorAttribution']['displayName'] ?? '' ),
			'author_uri' => esc_url_raw( $review['authorAttribution']['uri'] ?? '' ),
			'when'       => sanitize_text_field( $review['relativePublishTimeDescription'] ?? '' ),
		);
	}

	return array(
		'rating'   => (float) ( $body['rating'] ?? 0 ),
		'count'    => (int) $body['userRatingCount'],
		'maps_uri' => esc_url_raw( $body['googleMapsUri'] ?? '' ),
		'reviews'  => $reviews,
	);
}

/**
 * Clears the cached reviews when Clinic Settings are saved, so new keys take effect.
 *
 * @author Ananthakrishnan A <ananthakrishnan.ajayan@gmail.com>
 *
 * @param int|string $post_id Saved object ID; "options" for options pages.
 * @return void
 */
function dssdc_flush_google_place( $post_id ) {
	if ( 'options' === $post_id ) {
		delete_transient( DSSDC_REVIEWS_TRANSIENT );
	}
}
add_action( 'acf/save_post', 'dssdc_flush_google_place', 20 );

/**
 * Formats the rating for badges, e.g. "5" or "4.8".
 *
 * @author Ananthakrishnan A <ananthakrishnan.ajayan@gmail.com>
 *
 * @param float $rating Average rating.
 * @return string Formatted rating.
 */
function dssdc_format_rating( $rating ) {
	$rounded = round( (float) $rating, 1 );

	return number_format_i18n( $rounded, floor( $rounded ) === $rounded ? 0 : 1 );
}

/**
 * Prints a rating badge with the live Google rating and review count.
 *
 * @author Ananthakrishnan A <ananthakrishnan.ajayan@gmail.com>
 *
 * @param string $variant "hero" (card on desktop, pill on mobile) or "inline".
 * @return void
 */
function dssdc_rating_badge( $variant ) {
	$place = dssdc_google_place();

	if ( ! $place ) {
		return;
	}

	$label = sprintf(
		/* translators: 1: average rating, 2: number of reviews. */
		__( 'Rated %1$s out of 5 from %2$s Google reviews', 'dr-shilpa-shettys-dental-clinic' ),
		dssdc_format_rating( $place['rating'] ),
		number_format_i18n( $place['count'] )
	);
	?>
	<a class="dssdc-rating dssdc-rating--<?php echo esc_attr( $variant ); ?>" href="<?php echo esc_url( $place['maps_uri'] ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( $label ); ?>" data-dssdc-reveal>
		<span class="dssdc-rating__score">
			<?php dssdc_icon( 'google-g.svg', 31, 31, 'dssdc-rating__google' ); ?>
			<span class="dssdc-rating__value"><?php echo esc_html( dssdc_format_rating( $place['rating'] ) . '/5' ); ?></span>
			<?php dssdc_icon( 'star-rating.svg', 27, 27, 'dssdc-rating__star' ); ?>
		</span>
		<span class="dssdc-rating__count">
			<?php
			echo esc_html(
				sprintf(
					/* translators: %s: number of Google reviews. */
					__( '%s /Reviews', 'dr-shilpa-shettys-dental-clinic' ),
					number_format_i18n( $place['count'] )
				)
			);
			?>
		</span>
	</a>
	<?php
}
