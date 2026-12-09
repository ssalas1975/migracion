<?php
$term=get_term($term_id,$taxonomy_name);
if($term && !is_wp_error($term))
{
    $wpquery=guiarestaurantes_get_post_taxonomy($term->term_id,$term->taxonomy,$ipp);

?>

    <h4 class="titulo-zona">
        <a href="<?php echo get_term_link($term->term_id,$term->taxonomy) ?>" title="<?php echo $term->name?>">
            <?php echo $term->name?>
        </a>
    </h4>
    <span class="fila">

        <?php
        if ( $wpquery->have_posts()) :

            /* Start the Loop */
            while ( $wpquery->have_posts() ) :
                $wpquery->the_post();
                set_query_var( 'the_post',$wpquery->post);

                if($wpquery->current_post>0 && $wpquery->current_post % 2 == 0)
                {?>
    </span>
    <span class="fila">
        <?php
                }?>

        <span class="col4">
            <?php guiarestaurantes_get_template_part("common/post","size-l")?>
        </span>

        <?php

            endwhile;
        endif;
        ?>
    </span>

    <span class="botonera derecha">
        <a class="boton enlace mas-en" href="<?php echo get_term_link($term->term_id,$term->taxonomy) ?>" title="Más en: <?php echo $term->name?>">
            <span class="accion">
                Más en: <?php echo $term->name?>
            </span>
            <svg class="icono" viewbox="0 0 24 24">
                <path d="M8.59,16.58L13.17,12L8.59,7.41L10,6L16,12L10,18L8.59,16.58Z"></path>
            </svg>
        </a>
    </span>


<?php
}
?>