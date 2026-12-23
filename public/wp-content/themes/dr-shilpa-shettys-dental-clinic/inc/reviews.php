<?php
/**
 * Google rating badge and review helpers.
 *
 * The rating, review count, reviews link and the reviews themselves are typed
 * in by the clinic in Clinic Settings and on the Homepage.
 *
 * @package DrShilpaShettysDentalClinic
 * @author  Ananthakrishnan A <ananthakrishnan.ajayan@gmail.com>
 */

defined( 'ABSPATH' ) || exit;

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
 * Returns the reviews entered on the Homepage that have a name and text.
 *
 * @author Ananthakrishnan A <ananthakrishnan.ajayan@gmail.com>
 *
 * @return array<int, array{name: string, rating: int, text: string}> Reviews in admin order.
 */
function dssdc_reviews() {
	$reviews = array();

	foreach ( (array) dssdc_home( 'reviews' ) as $review ) {
		$name = trim( (string) ( $review['name'] ?? '' ) );
		$text = trim( (string) ( $review['text'] ?? '' ) );

		if ( '' === $name || '' === $text ) {
			continue;
		}

		$reviews[] = array(
			'name'   => $name,
			'rating' => min( 5, max( 1, (int) ( $review['rating'] ?? 5 ) ) ),
			'text'   => $text,
		);
	}

	return $reviews;
}

/**
 * Prints a rating badge with the Google rating and review count from Clinic Settings.
 *
 * Nothing is printed when no rating has been entered.
 *
 * @author Ananthakrishnan A <ananthakrishnan.ajayan@gmail.com>
 *
 * @param string $variant "hero" (card on desktop, pill on mobile) or "inline".
 * @return void
 */
function dssdc_rating_badge( $variant ) {
	$rating = (float) dssdc_setting( 'google_rating' );
	$count  = (int) dssdc_setting( 'google_review_count' );
	$url    = (string) dssdc_setting( 'google_reviews_url' );

	if ( $rating <= 0 ) {
		return;
	}

	$label = sprintf(
		/* translators: 1: average rating, 2: number of reviews. */
		__( 'Rated %1$s out of 5 from %2$s Google reviews', 'dr-shilpa-shettys-dental-clinic' ),
		dssdc_format_rating( $rating ),
		number_format_i18n( $count )
	);
	$tag = $url ? 'a' : 'p';
	?>
	<<?php echo esc_attr( $tag ); ?> class="dssdc-rating dssdc-rating--<?php echo esc_attr( $variant ); ?>"<?php echo $url ? ' href="' . esc_url( $url ) . '" target="_blank" rel="noopener"' : ''; ?> aria-label="<?php echo esc_attr( $label ); ?>" data-dssdc-reveal>
		<span class="dssdc-rating__score">
			<?php dssdc_icon( 'google-g.svg', 31, 31, 'dssdc-rating__google' ); ?>
			<span class="dssdc-rating__value"><?php echo esc_html( dssdc_format_rating( $rating ) . '/5' ); ?></span>
			<?php dssdc_icon( 'star-rating.svg', 27, 27, 'dssdc-rating__star' ); ?>
		</span>
		<span class="dssdc-rating__count">
			<?php
			echo esc_html(
				sprintf(
					/* translators: %s: number of Google reviews. */
					__( '%s /Reviews', 'dr-shilpa-shettys-dental-clinic' ),
					number_format_i18n( $count )
				)
			);
			?>
		</span>
	</<?php echo esc_attr( $tag ); ?>>
	<?php
}
