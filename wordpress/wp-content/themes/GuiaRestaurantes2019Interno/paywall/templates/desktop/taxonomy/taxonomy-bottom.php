
<span class="caja-portada">
    <span class="fila">
        <span class="col8">



            <?php
            global $wp_query;
            if($wp_query->post_count > get_option('posts_per_page')/2)
            {
                if ( have_posts() ) :

                    /* Start the Loop */

                    while ( have_posts() ) :
                        the_post();
                        set_query_var( 'the_post',$wp_query->post);

                        if($wp_query->current_post==0)
                            guiarestaurantes_get_template_part("common/featured","post");
                        else
                            guiarestaurantes_get_template_part("common/list","post");

                        if($wp_query->current_post==4)
                            break;

                    endwhile;


                endif;

            }
            ?>

            <?php guiarestaurantes_get_template_part("common/pagination",""); ?>

        </span>
        <span class="col4 sidebar">
            <?php guiarestaurantes_get_sidebar('gr-tax-sidebar-bottom') ?>
        </span>
    </span>
</span>