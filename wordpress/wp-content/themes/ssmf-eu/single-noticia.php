<?php get_header(); ?>
<main>
    <?php while (have_posts()) : the_post(); ?>

<div class="ssmf noticias">  
        <!-- BOTON SUPLEMENTO -->
        <?php get_template_part('includes/bloque', 'boton-suplemento'); ?>
        <!-- FIN BOTON SUPLEMENTO -->

        <!--MIGAS-->
		<div class="breadcrumb">
			<p><a href="<?php echo home_url(); ?>">SSMF</a> - <a href="<?php echo get_post_type_archive_link('noticia'); ?>">ALBISTEAK</a> - <?php the_title(); ?></p>
		</div>
		<!--FIN MIGAS-->

		<!--NOTICIA-->
		<article class="noticia">
		  <h1><?php the_title(); ?></h1>
		  <h2><?php echo get_field('subtitulo'); ?></h2>
		  <div class="fecha-autor"><p><?php echo get_the_date('Y/m/d'); ?></p><p><?php echo get_field('autor'); ?></p></div>
          <div class="desarrollo">
            <?php if ( has_post_thumbnail() ) : ?>
			  <figure>
                   <?php the_post_thumbnail('large'); ?> 

                <?php if ( wp_get_attachment_caption( get_post_thumbnail_id() ) ) : ?>
                    <figcaption>
                        <p><?php echo wp_get_attachment_caption( get_post_thumbnail_id() ); ?></p>
                    </figcaption>
                  <?php endif; ?>
              </figure>
              <?php endif; ?>
                <?php the_content(); ?>
            </div>
		</article>
			
			
		<!--FIN NOTICIA-->

		<!--MODULO NOTICIAS-->
        <?php get_template_part('includes/bloque', 'noticias'); ?>
    
		<!--FIN MODULO NOTICIAS-->
    



</div>




    <?php endwhile; ?>
</main>
<?php get_footer(); ?>