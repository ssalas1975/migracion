<?php
$term=get_term($term_id,$taxonomy_name);
if($term && !is_wp_error($term))
{
    $wpquery=guiarestaurantes_get_post_taxonomy($term->term_id,$term->taxonomy,$ipp);

?>

<section class="caja-portada carrusel">
    <span class="encabezado">
        <h4 class="titulo-carrusel">
            <?php echo $term->name?>
        </h4>
        <span class="enlaces">
            <a href="<?php echo get_term_link($term->term_id,$term->taxonomy) ?>" title="Todos los restaurantes: <?php echo $term->name?>">Ver todo</a>
        </span>
    </span>
    <span class="carrusel-restaurantes swiper-container" data-carrusel="carrusel_1">
        <span class="swiper-wrapper">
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
        </span>
        <div class="swiper-pagination"></div>
        <div class="swiper-button-prev">
            <svg class="icono" viewbox="0 0 24 24">
                <path d="M15.41,16.58L10.83,12L15.41,7.41L14,6L8,12L14,18L15.41,16.58Z"></path>
            </svg>
        </div>
        <div class="swiper-button-next">
            <svg class="icono" viewbox="0 0 24 24">
                <path d="M8.59,16.58L13.17,12L8.59,7.41L10,6L16,12L10,18L8.59,16.58Z"></path>
            </svg>
        </div>
    </span>
</section>
<?php
}
?>