<?php
/**
 * Template Name: Página directo
 */
get_header();
?>

	<!--DIRECTO-->
	<div class="live">
			<?php 
				$directo_activa = get_option('ssmf_directo_activa', 'oculto');
				if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
				<?php if ( (get_field('codigo_del_directo')) and ($directo_activa == 'visible') ) : ?>

						<?php echo get_field('codigo_del_directo'); ?>

				<?php endif; ?>
			<?php endwhile; else: ?>
				<p>Orrialde honetarako ez da edukiarik aurkitu.</p>
			<?php endif; ?>
	</div>
	<!--FIN DIRECTO-->

<?php
get_footer(); 

?>
