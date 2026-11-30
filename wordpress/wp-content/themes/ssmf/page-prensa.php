<?php
/**
 * Template Name: Página prensa
 */
get_header();
?>

<div class="ssmf agenda">

    <!-- BOTON SUPLEMENTO -->
    <?php get_template_part('includes/bloque', 'boton-suplemento'); ?>
    <!-- FIN BOTON SUPLEMENTO -->

		
		<!--MIGAS-->
		<div class="breadcrumb">
			<p><a href="<?php echo home_url(); ?>">SSMF</a> - PRENSA</p>
		</div>
		<!--FIN MIGAS-->



    <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
    <div class="listado prensa">
        <header>
        <h1><?php the_title(); ?></h1>
        </header>  
        <div class="contenido">
            <?php the_content(); ?>
            <?php if ( get_field('iframe') ) : ?>
                <div class="iframe-wrap">
                    <?php echo get_field('iframe'); ?>
                </div>
            <?php endif; ?>

        </div>

        <?php endwhile; else: ?>
            <p>No se ha encontrado contenido para esta página.</p>
        <?php endif; ?>
    </div>
</div>

<?php
get_footer();
?>
