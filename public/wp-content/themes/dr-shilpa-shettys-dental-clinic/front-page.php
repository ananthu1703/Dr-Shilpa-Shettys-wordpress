<?php
/**
 * Front page: the single-page clinic site.
 *
 * @package DrShilpaShettysDentalClinic
 * @author  Ananthakrishnan A <ananthakrishnan.ajayan@gmail.com>
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main" class="dssdc-main">
	<?php
	get_template_part( 'template-parts/section', 'hero' );
	get_template_part( 'template-parts/section', 'doctor' );
	get_template_part( 'template-parts/section', 'services' );
	get_template_part( 'template-parts/section', 'reviews' );
	get_template_part( 'template-parts/section', 'gallery' );
	get_template_part( 'template-parts/section', 'booking' );
	?>
</main>
<?php
get_footer();
