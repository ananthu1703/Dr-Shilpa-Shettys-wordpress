<?php
/**
 * Site header: logo, in-page navigation, phone and mobile menu toggle.
 *
 * @package DrShilpaShettysDentalClinic
 * @author  Ananthakrishnan A <ananthakrishnan.ajayan@gmail.com>
 */

defined( 'ABSPATH' ) || exit;

$dssdc_phone = (string) dssdc_setting( 'phone' );
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="dssdc-skip-link screen-reader-text" href="#main"><?php esc_html_e( 'Skip to content', 'dr-shilpa-shettys-dental-clinic' ); ?></a>

<header class="dssdc-header" id="top">
	<div class="dssdc-container dssdc-header__inner">
		<?php dssdc_logo( 'header' ); ?>

		<nav class="dssdc-nav" aria-label="<?php esc_attr_e( 'Main', 'dr-shilpa-shettys-dental-clinic' ); ?>">
			<ul class="dssdc-nav__list">
				<?php foreach ( dssdc_nav_items() as $dssdc_anchor => $dssdc_label ) : ?>
					<li><a href="#<?php echo esc_attr( $dssdc_anchor ); ?>"><?php echo esc_html( $dssdc_label ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</nav>

		<?php if ( $dssdc_phone ) : ?>
			<a class="dssdc-header__phone" href="<?php echo esc_url( dssdc_tel_url() ); ?>">
				<?php dssdc_icon( 'phone-call.svg', 24, 24, 'dssdc-header__phone-icon' ); ?>
				<span class="dssdc-header__phone-number"><?php echo esc_html( $dssdc_phone ); ?></span>
			</a>
		<?php endif; ?>

		<button class="dssdc-header__menu-toggle" type="button" aria-controls="dssdc-mobile-menu" aria-expanded="false" data-dssdc-menu-open>
			<?php dssdc_icon( 'hamburger.svg', 30, 24 ); ?>
			<span class="screen-reader-text"><?php esc_html_e( 'Open menu', 'dr-shilpa-shettys-dental-clinic' ); ?></span>
		</button>
	</div>
</header>
