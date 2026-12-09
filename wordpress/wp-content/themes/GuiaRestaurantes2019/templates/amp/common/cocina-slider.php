<?php
$term=get_term($term_id,$taxonomy_name);
if($term && !is_wp_error($term))
{
    $wpquery=guiarestaurantes_get_post_taxonomy($term->term_id,$term->taxonomy,$ipp);

?>
<section class="caja-portada carrusel">
    <span class="encabezado">
        <h4 class="titulo-carrusel"><?php echo $term->name?></h4>
        <span class="enlaces">
            <a href="<?php echo get_term_link($term->term_id,$term->taxonomy) ?>" title="Todos los restaurantes: <?php echo $term->name?>">Ver todo</a>
        </span>
    </span>
    <amp-carousel width="320" height="280" layout="responsive" type="slides" controls loop>
       
        <?php
    if ( $wpquery->have_posts()) :

        /* Start the Loop */

        while ( $wpquery->have_posts() ) :
            $wpquery->the_post();
            set_query_var( 'the_post',$wpquery->post);
            guiarestaurantes_get_template_part("common/cocina","slider-item");

        endwhile;
    endif;
        ?>

        <?php ?>

    </amp-carousel>
</section>
<?php
}
?>