<?php
/**
 * Plantilla 404 - Página no encontrada
 */
get_header();
?>
<main>
<div class="ssmf agenda">
<!--LISTADO-->
<div class="error-404">
    <h1>404 - Página no encontrada</h1>
    
    <article>
        <figure>
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/img/error-404-600x248.jpg" alt="Error 404" title="Página no encontrada"/>
            <figcaption>
                <p>Lo sentimos, la página que buscas no existe o ha sido movida.</p>
                <p>
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="btn-volver">Volver al inicio</a>
                </p>
            </figcaption>
        </figure>
    </article>

    <nav class="mas">
        <?php //get_search_form(); ?>
    </nav>  
</div>
<!--FIN LISTADO-->
</div>
<main>
<?php
get_footer();
?>