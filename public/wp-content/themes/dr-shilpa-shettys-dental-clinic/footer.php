<?php
/**
 * Site footer, floating contact bars, mobile menu and gallery lightbox.
 *
 * @package DrShilpaShettysDentalClinic
 * @author  Ananthakrishnan A <ananthakrishnan.ajayan@gmail.com>
 */

defined( 'ABSPATH' ) || exit;

$dssdc_phone   = (string) dssdc_setting( 'phone' );
$dssdc_address = (string) dssdc_setting( 'address_full' );
$dssdc_hours   = dssdc_lines( dssdc_setting( 'opening_hours' ) );
$dssdc_book    = dssdc_whatsapp_url();
$dssdc_chat    = dssdc_whatsapp_url( false );
$dssdc_tel     = dssdc_tel_url();
?>
<footer class="dssdc-footer">
	<div class="dssdc-footer__row dssdc-footer__row--top">
		<div class="dssdc-container dssdc-footer__grid">
			<div class="dssdc-footer__cell dssdc-footer__cell--brand">
				<?php dssdc_logo( 'footer' ); ?>
			</div>
			<nav class="dssdc-footer__cell dssdc-footer__cell--nav" aria-label="<?php esc_attr_e( 'Footer', 'dr-shilpa-shettys-dental-clinic' ); ?>">
				<ul class="dssdc-footer__nav">
					<li><a href="#top"><?php esc_html_e( 'Home', 'dr-shilpa-shettys-dental-clinic' ); ?></a></li>
					<?php foreach ( dssdc_nav_items() as $dssdc_anchor => $dssdc_label ) : ?>
						<li><a href="#<?php echo esc_attr( $dssdc_anchor ); ?>"><?php echo esc_html( $dssdc_label ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</nav>
		</div>
	</div>

	<div class="dssdc-footer__row dssdc-footer__row--info">
		<div class="dssdc-container dssdc-footer__grid">
			<div class="dssdc-footer__cell dssdc-footer__cell--address">
				<h2 class="dssdc-footer__heading"><?php esc_html_e( 'Address', 'dr-shilpa-shettys-dental-clinic' ); ?></h2>
				<?php if ( $dssdc_address ) : ?>
					<address class="dssdc-footer__address"><?php echo esc_html( $dssdc_address ); ?></address>
				<?php endif; ?>
				<?php dssdc_map_link( 'dark' ); ?>
			</div>

			<div class="dssdc-footer__cell dssdc-footer__cell--social">
				<h2 class="dssdc-footer__heading"><?php esc_html_e( 'Social Media', 'dr-shilpa-shettys-dental-clinic' ); ?></h2>
				<?php dssdc_social_links( array( 'facebook', 'instagram', 'youtube', 'whatsapp' ), 'dssdc-footer__social' ); ?>
			</div>

			<div class="dssdc-footer__cell dssdc-footer__cell--hours">
				<h2 class="dssdc-footer__heading"><?php esc_html_e( 'Working Hours', 'dr-shilpa-shettys-dental-clinic' ); ?></h2>
				<p class="dssdc-footer__days"><?php echo esc_html( dssdc_setting( 'opening_days' ) ); ?></p>
				<?php if ( $dssdc_hours ) : ?>
					<p class="dssdc-footer__times">
						<?php foreach ( $dssdc_hours as $dssdc_line ) : ?>
							<span><?php echo esc_html( $dssdc_line ); ?></span>
						<?php endforeach; ?>
					</p>
				<?php endif; ?>
				<?php if ( dssdc_setting( 'closed_text' ) ) : ?>
					<p class="dssdc-footer__closed">
						<span class="dssdc-footer__radio" aria-hidden="true">
							<?php dssdc_icon( 'radio-outer.svg', 18, 18, 'dssdc-footer__radio-outer' ); ?>
							<?php dssdc_icon( 'radio-inner.svg', 8, 8, 'dssdc-footer__radio-inner' ); ?>
							<?php dssdc_icon( 'radio-mobile.svg', 18, 18, 'dssdc-footer__radio-mobile' ); ?>
						</span>
						<span class="dssdc-footer__closed-text"><?php echo esc_html( dssdc_setting( 'closed_text' ) ); ?></span>
						<?php dssdc_icon( 'corner.svg', 31, 31, 'dssdc-footer__corner' ); ?>
					</p>
				<?php endif; ?>
			</div>
		</div>
	</div>

	<div class="dssdc-footer__row dssdc-footer__row--bottom">
		<div class="dssdc-container">
			<p class="dssdc-footer__copyright"><?php echo esc_html( dssdc_setting( 'copyright_text' ) ); ?></p>
		</div>
	</div>
</footer>

<div class="dssdc-quickbar" aria-label="<?php esc_attr_e( 'Contact the clinic', 'dr-shilpa-shettys-dental-clinic' ); ?>" role="region">
	<ul class="dssdc-quickbar__list" id="dssdc-quickbar-list">
		<?php if ( $dssdc_tel ) : ?>
			<li><a class="dssdc-quickbar__item" href="<?php echo esc_url( $dssdc_tel ); ?>"><?php esc_html_e( 'Call', 'dr-shilpa-shettys-dental-clinic' ); ?></a></li>
		<?php endif; ?>
		<?php if ( $dssdc_chat ) : ?>
			<li><a class="dssdc-quickbar__item dssdc-quickbar__item--wide" href="<?php echo esc_url( $dssdc_chat ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'WhatsApp', 'dr-shilpa-shettys-dental-clinic' ); ?></a></li>
		<?php endif; ?>
		<?php if ( $dssdc_book ) : ?>
			<li><a class="dssdc-quickbar__item dssdc-quickbar__item--book" href="<?php echo esc_url( $dssdc_book ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Book', 'dr-shilpa-shettys-dental-clinic' ); ?></a></li>
		<?php endif; ?>
	</ul>
	<button class="dssdc-quickbar__toggle" type="button" aria-controls="dssdc-quickbar-list" aria-expanded="false" data-dssdc-quickbar-toggle>
		<?php dssdc_icon( 'chat.svg', 64, 64 ); ?>
		<span class="screen-reader-text"><?php esc_html_e( 'Show contact options', 'dr-shilpa-shettys-dental-clinic' ); ?></span>
	</button>
</div>

<div class="dssdc-menu" id="dssdc-mobile-menu" hidden data-dssdc-menu>
	<div class="dssdc-menu__overlay" data-dssdc-menu-close></div>
	<div class="dssdc-menu__panel" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Menu', 'dr-shilpa-shettys-dental-clinic' ); ?>">
		<button class="dssdc-menu__close" type="button" data-dssdc-menu-close>
			<?php dssdc_icon( 'close.svg', 27, 27 ); ?>
			<span class="screen-reader-text"><?php esc_html_e( 'Close menu', 'dr-shilpa-shettys-dental-clinic' ); ?></span>
		</button>
		<ul class="dssdc-menu__nav">
			<?php foreach ( dssdc_nav_items() as $dssdc_anchor => $dssdc_label ) : ?>
				<li>
					<a href="#<?php echo esc_attr( $dssdc_anchor ); ?>" data-dssdc-menu-close>
						<?php echo esc_html( 'contact' === $dssdc_anchor ? __( 'Contact Us', 'dr-shilpa-shettys-dental-clinic' ) : $dssdc_label ); ?>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
		<div class="dssdc-menu__block dssdc-menu__block--address">
			<h2 class="dssdc-menu__heading"><?php esc_html_e( 'Address', 'dr-shilpa-shettys-dental-clinic' ); ?></h2>
			<?php if ( $dssdc_address ) : ?>
				<address class="dssdc-menu__address"><?php echo esc_html( $dssdc_address ); ?></address>
			<?php endif; ?>
			<?php dssdc_map_link( 'light' ); ?>
		</div>
		<div class="dssdc-menu__block">
			<h2 class="dssdc-menu__heading"><?php esc_html_e( 'Phone', 'dr-shilpa-shettys-dental-clinic' ); ?></h2>
			<?php if ( $dssdc_phone ) : ?>
				<a class="dssdc-menu__phone" href="<?php echo esc_url( $dssdc_tel ); ?>"><?php echo esc_html( $dssdc_phone ); ?></a>
			<?php endif; ?>
			<?php dssdc_social_links( array( 'facebook', 'instagram', 'youtube' ), 'dssdc-menu__social' ); ?>
		</div>
	</div>
</div>

<dialog class="dssdc-lightbox" aria-label="<?php esc_attr_e( 'Photo viewer', 'dr-shilpa-shettys-dental-clinic' ); ?>" data-dssdc-lightbox>
	<figure class="dssdc-lightbox__figure">
		<img class="dssdc-lightbox__image" src="data:," alt="" data-dssdc-lightbox-image>
		<figcaption class="dssdc-lightbox__counter" aria-live="polite" data-dssdc-lightbox-counter></figcaption>
	</figure>
	<button class="dssdc-arrow dssdc-arrow--prev dssdc-lightbox__prev" type="button" data-dssdc-lightbox-prev>
		<?php dssdc_icon( 'chevron-red.svg', 13, 7 ); ?>
		<span class="screen-reader-text"><?php esc_html_e( 'Previous photo', 'dr-shilpa-shettys-dental-clinic' ); ?></span>
	</button>
	<button class="dssdc-arrow dssdc-arrow--next dssdc-lightbox__next" type="button" data-dssdc-lightbox-next>
		<?php dssdc_icon( 'chevron-white.svg', 13, 7 ); ?>
		<span class="screen-reader-text"><?php esc_html_e( 'Next photo', 'dr-shilpa-shettys-dental-clinic' ); ?></span>
	</button>
	<button class="dssdc-lightbox__close" type="button" data-dssdc-lightbox-close>
		<?php dssdc_icon( 'close.svg', 27, 27 ); ?>
		<span class="screen-reader-text"><?php esc_html_e( 'Close', 'dr-shilpa-shettys-dental-clinic' ); ?></span>
	</button>
</dialog>

<?php wp_footer(); ?>
</body>
</html>
