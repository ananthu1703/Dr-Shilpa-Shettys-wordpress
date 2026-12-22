<?php
/**
 * Book an appointment section: Call, WhatsApp and Get Direction cards.
 *
 * @package DrShilpaShettysDentalClinic
 * @author  Ananthakrishnan A <ananthakrishnan.ajayan@gmail.com>
 */

defined( 'ABSPATH' ) || exit;

$dssdc_cards = array(
	array(
		'url'      => dssdc_tel_url(),
		'title'    => dssdc_home( 'booking_call_title' ),
		'subtitle' => dssdc_setting( 'phone' ),
		'icon'     => array( 'phone-tile.svg', 30, 30 ),
		'external' => false,
	),
	array(
		'url'      => dssdc_whatsapp_url(),
		'title'    => dssdc_home( 'booking_whatsapp_title' ),
		'subtitle' => dssdc_whatsapp_display(),
		'icon'     => array( 'whatsapp.svg', 30, 30 ),
		'external' => true,
	),
	array(
		'url'      => dssdc_setting( 'maps_url' ),
		'title'    => dssdc_home( 'booking_direction_title' ),
		'subtitle' => dssdc_setting( 'address_short' ),
		'icon'     => array( 'marker.svg', 30, 30 ),
		'external' => true,
	),
);
?>
<section class="dssdc-booking" id="contact" aria-labelledby="dssdc-booking-heading">
	<div class="dssdc-container">
		<h2 class="dssdc-section-heading" id="dssdc-booking-heading" data-dssdc-reveal><?php echo esc_html( dssdc_home( 'booking_heading' ) ); ?></h2>
		<ul class="dssdc-booking__cards">
			<?php foreach ( $dssdc_cards as $dssdc_card ) : ?>
				<?php
				if ( ! $dssdc_card['url'] ) {
					continue;
				}
				?>
				<li data-dssdc-reveal>
					<a class="dssdc-booking__card" href="<?php echo esc_url( $dssdc_card['url'] ); ?>"<?php echo $dssdc_card['external'] ? ' target="_blank" rel="noopener"' : ''; ?>>
						<span class="dssdc-booking__tile"><?php dssdc_icon( ...$dssdc_card['icon'] ); ?></span>
						<span class="dssdc-booking__text">
							<span class="dssdc-booking__title"><?php echo esc_html( $dssdc_card['title'] ); ?></span>
							<span class="dssdc-booking__subtitle"><?php echo esc_html( $dssdc_card['subtitle'] ); ?></span>
						</span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
