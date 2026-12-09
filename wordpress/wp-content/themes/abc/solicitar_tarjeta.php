
<?php
/**
 * Template Name: Solicitar Tarjeta
 *
 * @package WordPress
 * @subpackage ABC ORO
 *
 */

get_header(); ?>

	<div id="primary" class="content-area">
		<main id="solicitarTarjeta" class="site-main" role="main">
<?php echo get_forms_copy($post->ID); ?>


		</main>
	</div>
<?php get_footer('common'); ?>