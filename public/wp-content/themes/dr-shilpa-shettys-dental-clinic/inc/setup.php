<?php
/**
 * Theme supports, assets and front-end output tweaks.
 *
 * @package DrShilpaShettysDentalClinic
 * @author  Ananthakrishnan A <ananthakrishnan.ajayan@gmail.com>
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers theme supports and loads the text domain.
 *
 * @author Ananthakrishnan A <ananthakrishnan.ajayan@gmail.com>
 *
 * @return void
 */
function dssdc_setup() {
	load_theme_textdomain( 'dr-shilpa-shettys-dental-clinic', DSSDC_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array( 'search-form', 'gallery', 'caption', 'style', 'script' )
	);
}
add_action( 'after_setup_theme', 'dssdc_setup' );

/**
 * Enqueues the theme stylesheet and script.
 *
 * @author Ananthakrishnan A <ananthakrishnan.ajayan@gmail.com>
 *
 * @return void
 */
function dssdc_enqueue_assets() {
	wp_enqueue_style(
		'dssdc-main',
		DSSDC_URI . '/assets/css/main.css',
		array(),
		DSSDC_VERSION
	);

	wp_enqueue_script(
		'dssdc-main',
		DSSDC_URI . '/assets/js/main.js',
		array(),
		DSSDC_VERSION,
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);
}
add_action( 'wp_enqueue_scripts', 'dssdc_enqueue_assets' );

/**
 * Preloads the main text font so the first paint uses it.
 *
 * @author Ananthakrishnan A <ananthakrishnan.ajayan@gmail.com>
 *
 * @return void
 */
function dssdc_preload_fonts() {
	printf(
		'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
		esc_url( DSSDC_URI . '/assets/fonts/google-sans-flex-latin.woff2' )
	);
}
add_action( 'wp_head', 'dssdc_preload_fonts', 1 );
