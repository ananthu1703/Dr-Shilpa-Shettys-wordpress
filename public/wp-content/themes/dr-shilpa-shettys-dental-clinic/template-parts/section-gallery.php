<?php
/**
 * Gallery section: fixed featured photo on the left, auto-sliding photos on the right.
 *
 * Every photo opens in the lightbox printed in footer.php.
 *
 * @package DrShilpaShettysDentalClinic
 * @author  Ananthakrishnan A <ananthakrishnan.ajayan@gmail.com>
 */

defined( 'ABSPATH' ) || exit;

$dssdc_featured_id = (int) dssdc_home( 'gallery_featured_image' );
$dssdc_photo_ids   = array_map( 'intval', (array) dssdc_home( 'gallery_images' ) );
$dssdc_pages       = array_chunk( array_filter( $dssdc_photo_ids ), 4 );
$dssdc_line_1      = (string) dssdc_home( 'gallery_caption_line_1' );
$dssdc_line_2      = (string) dssdc_home( 'gallery_caption_line_2' );

if ( ! $dssdc_featured_id && ! $dssdc_pages ) {
	return;
}
?>
<section class="dssdc-gallery" id="gallery" aria-label="<?php esc_attr_e( 'Gallery', 'dr-shilpa-shettys-dental-clinic' ); ?>">
	<div class="dssdc-container dssdc-gallery__grid">
		<?php if ( $dssdc_featured_id ) : ?>
			<button class="dssdc-gallery__featured" type="button" data-dssdc-lightbox-item data-dssdc-full="<?php echo esc_url( (string) wp_get_attachment_image_url( $dssdc_featured_id, 'large' ) ); ?>" data-dssdc-reveal>
				<?php
				echo wp_get_attachment_image(
					$dssdc_featured_id,
					'large',
					false,
					array(
						'sizes'   => '(max-width: 767px) 390px, 436px',
						'loading' => 'lazy',
						'style'   => dssdc_crop_style( $dssdc_featured_id ),
					)
				);
				?>
				<?php if ( $dssdc_line_1 || $dssdc_line_2 ) : ?>
					<span class="dssdc-gallery__caption">
						<span class="dssdc-gallery__caption-1"><?php echo esc_html( $dssdc_line_1 ); ?></span>
						<span class="dssdc-gallery__caption-2"><?php echo esc_html( $dssdc_line_2 ); ?></span>
					</span>
				<?php endif; ?>
				<span class="screen-reader-text"><?php esc_html_e( 'Open photo', 'dr-shilpa-shettys-dental-clinic' ); ?></span>
			</button>
		<?php endif; ?>

		<?php if ( $dssdc_pages ) : ?>
			<div class="dssdc-gallery__slider" data-dssdc-gallery data-dssdc-reveal>
				<div class="dssdc-gallery__track" data-dssdc-gallery-track>
					<?php foreach ( $dssdc_pages as $dssdc_page_index => $dssdc_page ) : ?>
						<div class="dssdc-gallery__page"<?php echo 0 === $dssdc_page_index ? '' : ' aria-hidden="true"'; ?>>
							<?php foreach ( $dssdc_page as $dssdc_photo_id ) : ?>
								<button class="dssdc-gallery__tile" type="button" data-dssdc-lightbox-item data-dssdc-full="<?php echo esc_url( (string) wp_get_attachment_image_url( $dssdc_photo_id, 'large' ) ); ?>"<?php echo 0 === $dssdc_page_index ? '' : ' tabindex="-1"'; ?>>
									<?php
									echo wp_get_attachment_image(
										$dssdc_photo_id,
										'medium_large',
										false,
										array(
											'sizes'   => '(max-width: 767px) 195px, 334px',
											'loading' => 'lazy',
											'style'   => dssdc_crop_style( $dssdc_photo_id ),
										)
									);
									?>
									<span class="screen-reader-text"><?php esc_html_e( 'Open photo', 'dr-shilpa-shettys-dental-clinic' ); ?></span>
								</button>
							<?php endforeach; ?>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>
