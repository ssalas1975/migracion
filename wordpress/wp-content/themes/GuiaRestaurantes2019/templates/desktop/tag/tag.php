
<main class="main estructura-portada" role="main">
    
    <?php guiarestaurantes_get_template_part("tag/tag","top"); ?>

    <?php guiarestaurantes_get_template_part("common/fullwidth","author"); ?>

    <?php
    if($wp_query->post_count > get_option('posts_per_page')/2)
    {
        guiarestaurantes_get_template_part("tag/tag","bottom");
    }
    ?>

    <?php guiarestaurantes_get_template_part("common/sugerencias",""); ?>
</main>