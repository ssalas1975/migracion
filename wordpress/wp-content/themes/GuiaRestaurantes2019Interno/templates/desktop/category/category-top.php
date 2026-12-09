<?php
$taxnomy = get_queried_object();
?>
<span class="caja-portada">
    <span class="fila">
        <span class="col8">
            <h1 class="titulo-zona">Restaurantes en <?php echo $taxnomy->name ?></h1>

            <?php
            if ( have_posts() ) :

                /* Start the Loop */

                while ( have_posts() ) :
                    the_post();
                    set_query_var( 'the_post',$wp_query->post);

                    if($wp_query->current_post==0)
                        guiarestaurantes_get_template_part("common/featured","post");
                    else
                        guiarestaurantes_get_template_part("common/list","post");

                    if($wp_query->current_post==get_option('posts_per_page')/2)
                        break;

                endwhile;


            endif; ?>


        </span>
        <span class="col4 sidebar">
            <?php guiarestaurantes_get_sidebar('gr-tax-sidebar-top') ?>
        </span>
    </span>
</span>