<?php
/**
 * Hero section: heading, sub-text, buttons, photo and rating badge.
 *
 * @package DrShilpaShettysDentalClinic
 * @author  Ananthakrishnan A <ananthakrishnan.ajayan@gmail.com>
 */

defined( 'ABSPATH' ) || exit;

$dssdc_image_id = (int) dssdc_home( 'hero_image' );
$dssdc_book_url = dssdc_whatsapp_url();
?>
<section class="dssdc-hero" aria-labelledby="dssdc-hero-heading">
	<div class="dssdc-container dssdc-hero__inner">
		<div class="dssdc-hero__text" data-dssdc-reveal>
			<h1 class="dssdc-hero__heading" id="dssdc-hero-heading"><?php echo esc_html( dssdc_home( 'hero_heading' ) ); ?></h1>
			<p class="dssdc-hero__subtext"><?php echo esc_html( dssdc_home( 'hero_subtext' ) ); ?></p>
			<div class="dssdc-hero__actions">
				<?php if ( $dssdc_book_url ) : ?>
					<a class="dssdc-btn dssdc-btn--primary dssdc-hero__book" href="<?php echo esc_url( $dssdc_book_url ); ?>" target="_blank" rel="noopener"><?php echo esc_html( dssdc_home( 'hero_book_label' ) ); ?></a>
				<?php endif; ?>
				<a class="dssdc-btn dssdc-btn--outline dssdc-hero__services" href="#services">
					<span class="dssdc-hero__services-desktop"><?php echo esc_html( dssdc_home( 'hero_services_label' ) ); ?></span>
					<span class="dssdc-hero__services-mobile"><?php echo esc_html( dssdc_home( 'hero_services_label_mobile' ) ); ?></span>
				</a>
			</div>
		</div>

		<div class="dssdc-hero__media">
			<?php if ( $dssdc_image_id ) : ?>
				<div class="dssdc-hero__photo">
					<?php dssdc_icon( 'hero-ring.svg', 538, 538, 'dssdc-hero__ring' ); ?>
					<div class="dssdc-hero__circle">
						<?php
						echo wp_get_attachment_image(
							$dssdc_image_id,
							'full',
							false,
							array(
								'class'         => 'dssdc-hero__img',
								'sizes'         => '(max-width: 767px) 785px, 1148px',
								'loading'       => 'eager',
								'fetchpriority' => 'high',
							)
						);
						?>
					</div>
					<div class="dssdc-hero__pop" aria-hidden="true">
						<?php
						echo wp_get_attachment_image(
							$dssdc_image_id,
							'full',
							false,
							array(
								'class'   => 'dssdc-hero__img',
								'alt'     => '',
								'sizes'   => '(max-width: 767px) 785px, 1148px',
								'loading' => 'eager',
							)
						);
						?>
					</div>
				</div>
			<?php endif; ?>
			<?php dssdc_rating_badge( 'hero' ); ?>
		</div>
	</div>
</section>
