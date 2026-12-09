<?php

//Setup data

global $post;
setup_postdata($post);
set_query_var('post',$post);

?>
<main class="main estructura-ficha" role="main">
    <span class="bloque-principal">
        <?php guiarestaurantes_get_template_part("single/headline",""); ?>
        <span class="cuerpo-restaurante">
            <?php guiarestaurantes_get_template_part("common/rrss","tools"); ?>


            <?php
            if((get_post_meta(get_the_ID(),'mapa',true) && get_option( 'guiarestaurantes_use_gmaps', '' )) || (get_post_meta(get_the_ID(),'mapa_url',true) && !get_option( 'guiarestaurantes_use_gmaps', '' ))){
            ?>
            <input class="mostrar-mapa" id="mostrar_mapa" type="checkbox" name="mostrar_mapa" />
            <figure class="mapa-restaurante">
                <label class="cerrar-mapa" for="mostrar_mapa">
                    <svg class="icono" viewbox="0 0 24 24">
                        <path d="M19,6.41L17.59,5L12,10.59L6.41,5L5,6.41L10.59,12L5,17.59L6.41,19L12,13.41L17.59,19L19,17.59L13.41,12L19,6.41Z"></path>
                    </svg>
                </label>
                <span class="caja-mapa">
                    <iframe src="<?php echo guiarestaurantes_get_map_url_single(get_the_ID()) ?>" width="100%" height="100%" frameborder="0" style="border:0" allowfullscreen></iframe>
                </span>
                <figcaption>
                    <strong class="titulo">
                        <?php the_title() ?>
                    </strong>
                    <span class="direccion">
                        <?php echo get_post_meta(get_the_ID(),'calle',true)." ".get_post_meta(get_the_ID(),'numero',true); ?>,<?php echo get_term(get_post_meta(get_the_ID(),'localidad',true),'localidad')->name ?>
                    </span>
                </figcaption>
            </figure>
            <?php   } ?>

            <?php   the_content(); ?>
        </span>


        <?php  guiarestaurantes_get_template_part('single/comments',''); ?>


    </span>
    <span class="bloque-lateral sidebar">

        <?php guiarestaurantes_get_sidebar('gr-post-desktop') ?>


    </span>

    <span class="bloque-inferior">
        <span class="primera-zona">
            <?php
            $term= get_term(get_post_meta(get_the_ID(),'localidad',true),'localidad');
            $wpquery=guiarestaurantes_get_post_taxonomy($term->term_id,'localidad',4);
            set_query_var('title',$term->name);
            set_query_var('term_slug',$term->slug);
            if($wpquery->found_posts==0)
            {
                $wpquery=guiarestaurantes_get_post_taxonomy(guiarestaurantes_get_localidad_madrid_id(),'localidad',4);
                set_query_var('title',"Madrid");
            }

            set_query_var('the_posts',$wpquery->posts);

            guiarestaurantes_get_template_part("common/mas","restaurantes");
            ?>
        </span>

        <span class="segunda-zona">
            <?php
            $term=wp_get_post_terms(get_the_ID(),'tipo-cocina')[0];
            $wpquery=guiarestaurantes_get_post_taxonomy($term->term_id,'tipo-cocina',4);
            set_query_var('the_posts',$wpquery->posts);
            set_query_var('title',$term->name);
            set_query_var('term_slug',$term->slug);
            guiarestaurantes_get_template_part("common/mas","restaurantes");
            ?>
        </span>
    </span>

    <?php guiarestaurantes_get_template_part("common/sugerencias",""); ?>

</main>