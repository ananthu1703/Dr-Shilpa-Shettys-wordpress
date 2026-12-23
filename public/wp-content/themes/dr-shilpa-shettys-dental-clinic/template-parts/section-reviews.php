<?php
/**
 * Client Reviews section: reviews entered on the Homepage in an auto-sliding carousel.
 *
 * Hidden when no reviews have been entered. The View more button opens the
 * clinic's Google reviews.
 *
 * @package DrShilpaShettysDentalClinic
 * @author  Ananthakrishnan A <ananthakrishnan.ajayan@gmail.com>
 */

defined( 'ABSPATH' ) || exit;

$dssdc_reviews      = dssdc_reviews();
$dssdc_reviews_url  = (string) dssdc_setting( 'google_reviews_url' );
$dssdc_button_label = (string) dssdc_home( 'reviews_button_label' );

if ( ! $dssdc_reviews ) {
	return;
}
?>
<section class="dssdc-reviews" id="testimonials" aria-labelledby="dssdc-reviews-heading">
	<div class="dssdc-container" data-dssdc-carousel>
		<div class="dssdc-reviews__head" data-dssdc-reveal>
			<h2 class="dssdc-section-heading" id="dssdc-reviews-heading"><?php echo esc_html( dssdc_home( 'reviews_heading' ) ); ?></h2>
			<?php if ( $dssdc_reviews_url && $dssdc_button_label ) : ?>
				<div class="dssdc-reviews__more">
					<a class="dssdc-reviews__button" href="<?php echo esc_url( $dssdc_reviews_url ); ?>" target="_blank" rel="noopener">
						<?php echo esc_html( $dssdc_button_label ); ?>
						<?php dssdc_icon( 'chevron-white.svg', 13, 7 ); ?>
						<span class="screen-reader-text"><?php esc_html_e( '(opens Google reviews in a new tab)', 'dr-shilpa-shettys-dental-clinic' ); ?></span>
					</a>
				</div>
			<?php endif; ?>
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
							<span><?php echo esc_html( $dssdc_review['name'] ); ?></span>
						</p>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>
</section>
