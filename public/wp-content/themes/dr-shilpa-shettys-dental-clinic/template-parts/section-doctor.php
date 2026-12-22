<?php
/**
 * Doctor section: photo, guiding principle card, profile, accordion and rating.
 *
 * @package DrShilpaShettysDentalClinic
 * @author  Ananthakrishnan A <ananthakrishnan.ajayan@gmail.com>
 */

defined( 'ABSPATH' ) || exit;

$dssdc_photo_id  = (int) dssdc_home( 'doctor_photo' );
$dssdc_accordion = (array) dssdc_home( 'doctor_accordion' );
?>
<section class="dssdc-doctor" id="doctor" aria-labelledby="dssdc-doctor-heading">
	<div class="dssdc-container dssdc-doctor__grid">
		<div class="dssdc-doctor__media">
			<div class="dssdc-doctor__photo" data-dssdc-reveal>
				<?php dssdc_icon( 'swoosh-doctor.svg', 571, 539, 'dssdc-doctor__swoosh dssdc-doctor__swoosh--desktop' ); ?>
				<?php dssdc_icon( 'swoosh-doctor-mobile.svg', 502, 474, 'dssdc-doctor__swoosh dssdc-doctor__swoosh--mobile' ); ?>
				<?php
				if ( $dssdc_photo_id ) {
					echo wp_get_attachment_image(
						$dssdc_photo_id,
						'full',
						false,
						array(
							'class'   => 'dssdc-doctor__img',
							'sizes'   => '(max-width: 767px) 408px, 584px',
							'loading' => 'lazy',
						)
					);
				}
				?>
			</div>

			<div class="dssdc-doctor__principle" data-dssdc-reveal>
				<h3 class="dssdc-doctor__principle-title"><?php echo esc_html( dssdc_home( 'principle_title' ) ); ?></h3>
				<p class="dssdc-doctor__principle-text">
					<?php foreach ( dssdc_lines( dssdc_home( 'principle_text' ) ) as $dssdc_line ) : ?>
						<span><?php echo esc_html( $dssdc_line ); ?></span>
					<?php endforeach; ?>
				</p>
			</div>
		</div>

		<div class="dssdc-doctor__profile" data-dssdc-reveal>
			<h2 class="dssdc-doctor__name" id="dssdc-doctor-heading"><?php echo esc_html( dssdc_home( 'doctor_name' ) ); ?></h2>
			<p class="dssdc-doctor__title">
				<span><?php echo esc_html( dssdc_home( 'doctor_title' ) ); ?></span>
				<span class="dssdc-doctor__divider" aria-hidden="true">|</span>
				<span><?php echo esc_html( dssdc_experience_text() ); ?></span>
			</p>
			<p class="dssdc-doctor__bio"><?php echo esc_html( dssdc_home( 'doctor_bio' ) ); ?></p>
		</div>

		<?php if ( $dssdc_accordion ) : ?>
			<div class="dssdc-accordion" data-dssdc-accordion data-dssdc-reveal>
				<?php
				foreach ( $dssdc_accordion as $dssdc_index => $dssdc_item ) :
					$dssdc_panel_id = 'dssdc-principle-' . ( $dssdc_index + 1 );
					$dssdc_text     = trim( (string) ( $dssdc_item['text'] ?? '' ) );
					$dssdc_open     = 0 === $dssdc_index && '' !== $dssdc_text;
					?>
					<div class="dssdc-accordion__item<?php echo $dssdc_open ? ' is-open' : ''; ?>">
						<h3 class="dssdc-accordion__heading">
							<button class="dssdc-accordion__button" type="button" aria-expanded="<?php echo $dssdc_open ? 'true' : 'false'; ?>" aria-controls="<?php echo esc_attr( $dssdc_panel_id ); ?>"<?php echo '' === $dssdc_text ? ' aria-disabled="true"' : ''; ?>>
								<span><?php echo esc_html( $dssdc_item['title'] ?? '' ); ?></span>
								<?php dssdc_icon( 'chevron-down.svg', 21, 21, 'dssdc-chevron dssdc-chevron--closed' ); ?>
								<?php dssdc_icon( 'chevron-down-red.svg', 21, 21, 'dssdc-chevron dssdc-chevron--open' ); ?>
							</button>
						</h3>
						<div class="dssdc-accordion__panel" id="<?php echo esc_attr( $dssdc_panel_id ); ?>" role="region"<?php echo $dssdc_open ? '' : ' hidden'; ?>>
							<p><?php echo esc_html( $dssdc_text ); ?></p>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<div class="dssdc-doctor__rating">
			<?php dssdc_rating_badge( 'inline' ); ?>
		</div>
	</div>
</section>
