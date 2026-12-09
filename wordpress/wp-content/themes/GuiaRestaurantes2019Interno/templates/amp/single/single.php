<?php

//Setup data

global $post;
setup_postdata($post);
echo '<!-- single amp template folder -->';
?>
<main class="main estructura-ficha" role="main">
    <span class="bloque-principal">
        <?php guiarestaurantes_get_template_part("single/headline", ""); ?>
        <span class="cuerpo-restaurante">
            <?php guiarestaurantes_get_template_part("common/rrss", "tools"); ?>


            <?php
            if ((get_post_meta(get_the_ID(), 'mapa', true) && get_option('guiarestaurantes_use_gmaps', '')) || (get_post_meta(get_the_ID(), 'mapa_url', true) && !get_option('guiarestaurantes_use_gmaps', ''))) {
                ?>
            <input class="mostrar-mapa" id="mostrar_mapa" type="checkbox" name="mostrar_mapa" />
            <figure class="mapa-restaurante">
                <label class="cerrar-mapa" for="mostrar_mapa">
                    <svg class="icono" viewbox="0 0 24 24">
                        <path d="M19,6.41L17.59,5L12,10.59L6.41,5L5,6.41L10.59,12L5,17.59L6.41,19L12,13.41L17.59,19L19,17.59L13.41,12L19,6.41Z"></path>
                    </svg>
                </label>
                <span class="caja-mapa">
                    <amp-iframe src="<?php echo guiarestaurantes_get_map_url_single(get_the_ID()) ?>" width=300 height=300 layout="responsive" title="Mapa"
                        sandbox="allow-scripts"
                        frameborder="0">
                        <amp-img layout="fill" src="https://pre-static4.abc.es/assets/latest/img/guia-restaurantes/logo-guia-restaurantes.svg" placeholder></amp-img>
                    </amp-iframe>
                </span>
                <figcaption>
                    <strong class="titulo">
                        <?php the_title() ?>
                    </strong>
                    <span class="direccion">
                        <?php echo get_post_meta(get_the_ID(), 'calle', true)." ".get_post_meta(get_the_ID(), 'numero', true); ?>,<?php echo get_term(get_post_meta(get_the_ID(), 'localidad', true), 'localidad')->name ?>
                    </span>
                </figcaption>
            </figure>
            <?php
            } ?>

            <?php
            echo '<!-- SINGLE AMP FOLDER TEMPLATE ';
            echo 'BLOG_TYPE_VIÑETA ' . BLOG_TYPE_VINETA;
            echo ' PAYWALL_USER_TYPE ' . PAYWALL_USER_TYPE;
            echo ' EXTRA ' . get_post_meta($post->ID, "extra", true);
            echo ' REGISTER USER ' . get_post_meta($post->ID, 'registerUser', true);
            echo ' CLOSE TYPE ' . get_option('paywalloptions')["closeBlogUsertype"];
            echo ' -->';

            $limit_characters_count = PayWallOptionsManagerFactory::getManager()->getOption("characters");
            if ($limit_characters_count) {
                $content = get_the_content();
                $contetToInsert = apply_filters('the_content', $content);
                $contetToInsert = wp_strip_all_tags($contetToInsert);
                
                $words = str_word_count($contetToInsert, 2, 'àèìòùáéíóú,.');
                $pos = array_keys($words);
                
                $uno = $words[$pos[($limit_characters_count+1)]];
                $dos = $words[$pos[($limit_characters_count+2)]];
                $tres = $words[$pos[($limit_characters_count+3)]];
                $cadenaBuscar = $uno . ' ' . $dos . ' ' . $tres;
                $content = apply_filters('the_content', $content);
                $content = str_replace($cadenaBuscar, '</p><span class="paywall"><p>'.$cadenaBuscar, $content);
                $content =  $content.'</span>';
            } else {
                $content = get_the_content();
            }

            guiarestaurantes_content_amp_mobile_ads($content);
            // guiarestaurantes_content_amp_mobile_ads(apply_filters('the_content',get_the_content()));
            ?>

        </span>
    </span>
    <span class="bloque-lateral sidebar">

        <?php guiarestaurantes_get_sidebar('gr-post-desktop') ?>


    </span>

    <span class="bloque-inferior">
        <span class="primera-zona">
            <?php
            $term= get_term(get_post_meta(get_the_ID(), 'localidad', true), 'localidad');
            $wpquery=guiarestaurantes_get_post_taxonomy($term->term_id, 'localidad', 4);
            set_query_var('the_posts', $wpquery->posts);
            set_query_var('title', $term->name);
            guiarestaurantes_get_template_part("common/mas", "restaurantes");
            ?>
        </span>

        <span class="segunda-zona">
            <?php
            $term=wp_get_post_terms(get_the_ID(), 'tipo-cocina')[0];
            $wpquery=guiarestaurantes_get_post_taxonomy($term->term_id, 'tipo-cocina', 4);
            set_query_var('the_posts', $wpquery->posts);
            set_query_var('title', $term->name);
            guiarestaurantes_get_template_part("common/mas", "restaurantes");
            ?>
        </span>
    </span>

    <?php guiarestaurantes_get_template_part("common/sugerencias", ""); ?>

</main>