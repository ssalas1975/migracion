<?php 

get_header(); ?>
<main>


	<!--HOME-->
	<div class="ssmf agenda">
		
				
    <!-- BOTON SUPLEMENTO -->
    <?php get_template_part('includes/bloque', 'boton-suplemento'); ?>
    <!-- FIN BOTON SUPLEMENTO -->
		
		<!--MIGAS-->
		<div class="breadcrumb">
			<p><a href="<?php echo home_url(); ?>">SSMF</a></p>
		</div>
		<!--FIN MIGAS-->
		

		
		
		
	</div>
	<!--FIN HOME-->



    <?php //if (have_posts()) : while (have_posts()) : the_post(); ?>
        <!-- <h2><a href="<?php //the_permalink(); ?>"><?php //the_title(); ?></a></h2> -->
        <?php //the_excerpt(); ?>
    <?php //endwhile; else: ?>
        <!-- <p>No hay contenido disponible.</p> -->
    <?php //endif; ?>


    


</main>
<?php get_footer(); ?>