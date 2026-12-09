
<main class="main estructura-portada" role="main">

    <?php
    guiarestaurantes_get_template_part("taxonomy/taxonomy","top");


    if((guiarestaurantes_exists_post_taxonomy_coordinates(get_queried_object()) && get_option( 'guiarestaurantes_use_gmaps', '' )) || get_term_meta(get_queried_object()->term_id,'mapa_url',true))
        guiarestaurantes_get_template_part("taxonomy/taxonomy","map");

    guiarestaurantes_get_template_part("common/fullwidth","author");



    guiarestaurantes_get_template_part("taxonomy/taxonomy","bottom");



    guiarestaurantes_get_template_part("common/sugerencias",""); ?>
</main>