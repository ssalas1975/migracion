
<main class="main estructura-portada" role="main">

    <?php

    global $wp_query;
    $wp_query=guiarestaurantes_get_search_by_rango_precio(get_queried_object());

    guiarestaurantes_get_template_part("taxonomy/taxonomy","top");


    guiarestaurantes_get_template_part("common/fullwidth","author");


    guiarestaurantes_get_template_part("taxonomy/taxonomy","bottom");


    guiarestaurantes_get_template_part("common/sugerencias","");

    ?>
</main>