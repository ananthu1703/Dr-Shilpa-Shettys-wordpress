<?php
/**
 * Services section: tabs on desktop, accordion on mobile, then the Book button.
 *
 * @package DrShilpaShettysDentalClinic
 * @author  Ananthakrishnan A <ananthakrishnan.ajayan@gmail.com>
 */

defined( 'ABSPATH' ) || exit;

$dssdc_services = array_values( array_filter( (array) dssdc_home( 'services' ), static fn( $service ) => ! empty( $service['name'] ) ) );
$dssdc_book_url = dssdc_whatsapp_url();
$dssdc_label    = (string) dssdc_home( 'services_button_label' );
?>
<section class="dssdc-services" id="services" aria-labelledby="dssdc-services-heading">
	<div class="dssdc-container">
		<h2 class="dssdc-section-heading" id="dssdc-services-heading" data-dssdc-reveal><?php echo esc_html( dssdc_home( 'services_heading' ) ); ?></h2>

		<?php if ( $dssdc_services ) : ?>
			<div class="dssdc-services__box" style="--dssdc-count: <?php echo (int) count( $dssdc_services ); ?>" data-dssdc-services data-dssdc-reveal>
				<?php
				foreach ( $dssdc_services as $dssdc_index => $dssdc_service ) :
					$dssdc_active   = 0 === $dssdc_index;
					$dssdc_panel_id = 'dssdc-service-' . ( $dssdc_index + 1 );
					$dssdc_image_id = (int) ( $dssdc_service['image'] ?? 0 );
					$dssdc_points   = dssdc_lines( $dssdc_service['points'] ?? '' );
					?>
					<div class="dssdc-service<?php echo $dssdc_active ? ' is-active' : ''; ?>">
						<h3 class="dssdc-service__heading">
							<button class="dssdc-service__tab" type="button" aria-expanded="<?php echo $dssdc_active ? 'true' : 'false'; ?>" aria-controls="<?php echo esc_attr( $dssdc_panel_id ); ?>">
								<span class="dssdc-service__number"><?php echo esc_html( sprintf( '%02d', $dssdc_index + 1 ) ); ?></span>
								<span class="dssdc-service__name"><?php echo esc_html( $dssdc_service['name'] ); ?></span>
								<?php dssdc_icon( 'chevron-down.svg', 21, 21, 'dssdc-chevron dssdc-chevron--closed' ); ?>
								<?php dssdc_icon( 'chevron-down-red.svg', 21, 21, 'dssdc-chevron dssdc-chevron--open' ); ?>
							</button>
						</h3>
						<div class="dssdc-service__panel" id="<?php echo esc_attr( $dssdc_panel_id ); ?>" role="region" aria-label="<?php echo esc_attr( $dssdc_service['name'] ); ?>"<?php echo $dssdc_active ? '' : ' hidden'; ?>>
							<p class="dssdc-service__title" aria-hidden="true"><?php echo esc_html( $dssdc_service['name'] ); ?></p>
							<?php if ( $dssdc_image_id ) : ?>
								<div class="dssdc-service__image">
									<?php
									echo wp_get_attachment_image(
										$dssdc_image_id,
										'large',
										false,
										array(
											'sizes'   => '(max-width: 767px) 360px, 470px',
											'loading' => 'lazy',
											'style'   => dssdc_crop_style( $dssdc_image_id ),
										)
									);
									?>
								</div>
							<?php endif; ?>
							<?php if ( $dssdc_points ) : ?>
								<ul class="dssdc-service__points">
									<?php foreach ( $dssdc_points as $dssdc_point ) : ?>
										<li><?php dssdc_icon( 'bullet-arrow.svg', 10, 10, 'dssdc-service__bullet' ); ?><?php echo esc_html( $dssdc_point ); ?></li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<?php if ( $dssdc_book_url && $dssdc_label ) : ?>
			<p class="dssdc-services__cta" data-dssdc-reveal>
				<a class="dssdc-btn dssdc-btn--primary" href="<?php echo esc_url( $dssdc_book_url ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $dssdc_label ); ?></a>
			</p>
		<?php endif; ?>
	</div>
</section>
