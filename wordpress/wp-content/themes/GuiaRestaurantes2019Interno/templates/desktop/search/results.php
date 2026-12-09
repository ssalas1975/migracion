<?php
global $wp_query;
$wp_query=guiarestaurantes_get_search_wpquery();
?>

<span class="fila">

    <?php guiarestaurantes_get_template_part("search/filter",""); ?>

    <span class="col6">

        <?php

        if ( $wp_query->have_posts() ) :

            /* Start the Loop */
            while ( $wp_query->have_posts() ) :
                the_post();
                set_query_var( 'the_post',$wp_query->post);
                guiarestaurantes_get_template_part("search/list","result");
            endwhile;


        endif;

        ?>


        <?php guiarestaurantes_get_template_part("common/pagination",""); ?>


    </span>
    <span class="col4 sidebar">
        <?php guiarestaurantes_get_sidebar('gr-search-desktop') ?>
    </span>
</span>
