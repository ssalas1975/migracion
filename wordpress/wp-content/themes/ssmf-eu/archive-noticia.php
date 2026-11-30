<?php 
/**
 * Plantilla para el archivo de Noticias (archive-noticia.php)
 */
get_header(); ?>
<main id="primary" class="site-main">


<div class="ssmf noticias">  
    <!-- BOTON SUPLEMENTO -->
    <?php get_template_part('includes/bloque', 'boton-suplemento'); ?>
    <!-- FIN BOTON SUPLEMENTO -->

        <!--MIGAS-->
		<div class="breadcrumb">
			<p><a href="<?php echo home_url(); ?>">SSMF</a> - BERRIAK</p>
		</div>
		<!--FIN MIGAS-->




    <!-- LISTADO -->
    <div class="listado" id="listado-noticias">
        <h1>Berriak</h1>
<?php

// $noticias_por_pagina = get_option('noticias_por_pagina', 6);
// echo '<!-- Noticias por página: ' . $noticias_por_pagina . ' -->';
?>
        <div id="contenedor-noticias" class="listado">
            <?php if ( have_posts() ) : ?>
                <?php while ( have_posts() ) : the_post(); ?>
                    <article class="noticia-item">
                        <figure>
                            <a href="<?php the_permalink(); ?>">
                                <?php if ( has_post_thumbnail() ) : ?>
                                    <?php the_post_thumbnail( 'medium' ); ?>
                                <?php else : ?>
                                    <img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/img/placeholder.jpg' ); ?>" alt="<?php the_title(); ?>" />
                                <?php endif; ?>

                                <figcaption>
                                    <p><?php the_title(); ?></p>
                                </figcaption>
                            </a>
                        </figure>
                    </article>
                <?php endwhile; ?>
            <?php else : ?>
                <p>Ez dago oraindik albisterik argitaratuta.</p>
            <?php endif; ?>
        </div>

        <?php
        // Control para el botón: sólo mostrar si hay más páginas
        global $wp_query;
        $paged = max( 1, get_query_var( 'paged' ) );
        $max_pages = (int) $wp_query->max_num_pages;

        if ( $max_pages > $paged ) : ?>
            <nav class="mas">
                <a id="cargar-mas" data-page="<?php echo esc_attr( $paged ); ?>" data-max="<?php echo esc_attr( $max_pages ); ?>">gehiago ikusi</a>
            </nav>
        <?php endif; ?>

    </div>
    <!-- FIN LISTADO -->





</div>
</main>
<?php get_footer(); ?>