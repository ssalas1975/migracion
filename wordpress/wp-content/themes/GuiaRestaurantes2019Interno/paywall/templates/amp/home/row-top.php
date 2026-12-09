
<span class="caja-portada">
    <span class="fila">
        <span class="col8">
            <span class="titulo-portada">
                <amp-img src="<?php echo guiarestaurantes_get_blog_image() ?>" alt="Carlos Maribona" layout="fixed" width="58" height="50"></amp-img>
                <span class="texto">
                    Últimos
                    <h1>restaurantes</h1> seleccionados por C. Maribona
                </span>
            </span>

            <?php
            if ( have_posts() ) :

                /* Start the Loop */

                while ( have_posts() ) :
                    the_post();
                    set_query_var( 'the_post',$wp_query->post);

                    if($wp_query->current_post==0)
                    {
                        guiarestaurantes_get_template_part("common/featured","post");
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
        <span class="col4">
            <?php guiarestaurantes_get_sidebar('gr-home-sidebar-top-desktop') ?>
        </span>
    </span>
</span>