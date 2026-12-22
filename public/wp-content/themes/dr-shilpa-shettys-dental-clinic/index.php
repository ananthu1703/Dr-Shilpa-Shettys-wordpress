<?php
/**
 * Fallback template for any view other than the front page.
 *
 * @package DrShilpaShettysDentalClinic
 * @author  Ananthakrishnan A <ananthakrishnan.ajayan@gmail.com>
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main" class="dssdc-main dssdc-page">
	<div class="dssdc-container">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article <?php post_class(); ?>>
				<h1 class="dssdc-section-heading"><?php the_title(); ?></h1>
				<?php the_content(); ?>
			</article>
			<?php
		endwhile;
		?>
	</div>
</main>
<?php
get_footer();
