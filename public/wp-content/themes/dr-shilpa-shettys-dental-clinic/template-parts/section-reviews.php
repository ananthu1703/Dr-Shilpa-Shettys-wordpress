<?php
/**
 * Client Reviews section: live Google reviews in a carousel.
 *
 * Hidden entirely when no Google data has ever been fetched, so no placeholder
 * or invented reviews are ever shown.
 *
 * @package DrShilpaShettysDentalClinic
 * @author  Ananthakrishnan A <ananthakrishnan.ajayan@gmail.com>
 */

defined( 'ABSPATH' ) || exit;

$dssdc_place   = dssdc_google_place();
$dssdc_reviews = $dssdc_place ? $dssdc_place['reviews'] : array();

if ( ! $dssdc_reviews ) {
	return;
}
?>
<section class="dssdc-reviews" id="testimonials" aria-labelledby="dssdc-reviews-heading">
	<div class="dssdc-container" data-dssdc-carousel>
		<div class="dssdc-reviews__head" data-dssdc-reveal>
			<h2 class="dssdc-section-heading" id="dssdc-reviews-heading"><?php echo esc_html( dssdc_home( 'reviews_heading' ) ); ?></h2>
			<div class="dssdc-reviews__arrows">
				<button class="dssdc-arrow dssdc-arrow--prev" type="button" data-dssdc-carousel-prev>
					<?php dssdc_icon( 'chevron-red.svg', 13, 7 ); ?>
					<span class="screen-reader-text"><?php esc_html_e( 'Previous review', 'dr-shilpa-shettys-dental-clinic' ); ?></span>
				</button>
				<button class="dssdc-arrow dssdc-arrow--next" type="button" data-dssdc-carousel-next>
					<?php dssdc_icon( 'chevron-white.svg', 13, 7 ); ?>
					<span class="screen-reader-text"><?php esc_html_e( 'Next review', 'dr-shilpa-shettys-dental-clinic' ); ?></span>
				</button>
			</div>
		</div>

		<div class="dssdc-reviews__viewport" data-dssdc-carousel-viewport data-dssdc-reveal>
			<ul class="dssdc-reviews__track" data-dssdc-carousel-track>
				<?php
				foreach ( $dssdc_reviews as $dssdc_review ) :
					$dssdc_stars_label = sprintf(
						/* translators: %d: star rating from 1 to 5. */
						__( 'Rated %d out of 5', 'dr-shilpa-shettys-dental-clinic' ),
						$dssdc_review['rating']
					);
					?>
					<li class="dssdc-review" data-dssdc-reveal>
						<p class="dssdc-review__stars" role="img" aria-label="<?php echo esc_attr( $dssdc_stars_label ); ?>">
							<?php for ( $dssdc_star = 1; $dssdc_star <= 5; $dssdc_star++ ) : ?>
								<?php dssdc_icon( 'star.svg', 20, 20, $dssdc_star <= $dssdc_review['rating'] ? 'dssdc-star' : 'dssdc-star dssdc-star--empty' ); ?>
							<?php endfor; ?>
						</p>
						<blockquote class="dssdc-review__text"><p><?php echo esc_html( $dssdc_review['text'] ); ?></p></blockquote>
						<p class="dssdc-review__author">
							<?php dssdc_icon( 'google-avatar.svg', 50, 50, 'dssdc-review__avatar' ); ?>
							<?php if ( $dssdc_review['author_uri'] ) : ?>
								<a href="<?php echo esc_url( $dssdc_review['author_uri'] ); ?>" target="_blank" rel="noopener nofollow"><?php echo esc_html( $dssdc_review['author'] ); ?></a>
							<?php else : ?>
								<span><?php echo esc_html( $dssdc_review['author'] ); ?></span>
							<?php endif; ?>
						</p>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>

		<p class="dssdc-reviews__attribution">
			<?php esc_html_e( 'Reviews from Google', 'dr-shilpa-shettys-dental-clinic' ); ?>
			<?php if ( $dssdc_place['maps_uri'] ) : ?>
				&middot; <a href="<?php echo esc_url( $dssdc_place['maps_uri'] ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'See all reviews on Google Maps', 'dr-shilpa-shettys-dental-clinic' ); ?></a>
			<?php endif; ?>
		</p>
	</div>
</section>
