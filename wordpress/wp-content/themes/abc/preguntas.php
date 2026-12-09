
<?php
/**
 * Template Name: Preguntas
 *
 * @package WordPress
 * @subpackage ABC ORO
 *
 */

get_header(); ?>

	<div id="primary" class="content-area">
		<main id="preguntasABC" class="site-main" role="main">

<?php echo get_preguntas_copy($post->ID); ?>

		</main>
	</div>
<?php get_footer(); ?>