
<?php
/**
 * Template Name: Sorteos ABC
 *
 * @package WordPress
 * @subpackage ABC ORO
 *
 */

get_header(); ?>

	<div id="primary" class="content-area">
		<?php echo get_menu_beneficios($post->ID);?>

		<main id="sorteosABC" class="site-main" role="main">

<?php echo get_promociones_exclusivas($post->ID); ?>

		</main>
	</div>
<?php get_footer(); ?>