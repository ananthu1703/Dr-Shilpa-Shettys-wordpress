<?php
/**
 * Theme bootstrap: loads the theme modules.
 *
 * @package DrShilpaShettysDentalClinic
 * @author  Ananthakrishnan A <ananthakrishnan.ajayan@gmail.com>
 */

defined( 'ABSPATH' ) || exit;

define( 'DSSDC_VERSION', wp_get_theme( get_template() )->get( 'Version' ) );
define( 'DSSDC_DIR', get_template_directory() );
define( 'DSSDC_URI', get_template_directory_uri() );

require DSSDC_DIR . '/inc/setup.php';
require DSSDC_DIR . '/inc/helpers.php';
require DSSDC_DIR . '/inc/fields.php';
require DSSDC_DIR . '/inc/google-reviews.php';
require DSSDC_DIR . '/inc/admin.php';
