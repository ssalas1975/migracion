
<?php
/**
 * Template Name: Beneficios
 *
 * @package WordPress
 * @subpackage ABC ORO
 *
 */

get_header(); ?>

	<div id="primary" class="content-area">
		<main id="beneficiosABC" class="site-main" role="main">
			
<?php echo get_beneficios_copy($post->ID); ?>
		</main>
	</div>
<?php get_footer(); ?>