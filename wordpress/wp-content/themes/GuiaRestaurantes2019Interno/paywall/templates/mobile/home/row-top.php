
<span class="caja-portada">
    <span class="fila">
        <span class="col8">
            <span class="titulo-portada">
                <img src="<?php echo guiarestaurantes_get_blog_image() ?>" alt="Carlos Maribona" />
                <span class="texto">
                    Últimos
                    <h1>restaurantes</h1> seleccionados por C. Maribona
                </span>
            </span>

            <?php
            $category_ads=guiarestaurantes_get_ads_amp_mobile_config_category();

            if ( have_posts() ) :

                /* Start the Loop */

                while ( have_posts() ) :
                    the_post();
                    set_query_var( 'the_post',$wp_query->post);

                    if($wp_query->current_post==0)
                    {
                        guiarestaurantes_get_template_part("common/featured","post");

                        if(array_key_exists($wp_query->current_post,$category_ads))
                        {
                            echo guiarestaurantes_get_mobile_ad($category_ads[$wp_query->current_post]);
                        }

                        break;
                    }
                endwhile;
            ?>

            <span class="fila">
                <?php
                while ( have_posts() ) :
                    the_post();
                    set_query_var( 'the_post',$wp_query->post);
                ?>
                <span class="col4">
                    <?php
                    guiarestaurantes_get_template_part("common/medium","post");

                    if($wp_query->current_post==2)
                    {
                        echo " </span>";
                        break;
                    }
                    ?>
                </span>

                <?php

                endwhile;

                ?>

            </span>
            <?php

            endif; ?>

        </span>
        <span class="col4 sidebar">
            <?php guiarestaurantes_get_sidebar('gr-home-sidebar-top-desktop') ?>
        </span>
    </span>
</span>