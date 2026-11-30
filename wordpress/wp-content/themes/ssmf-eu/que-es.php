<?php
/*
Template Name: Qué es
*/
get_header();

// === Campos del Hero ===
$hero_titulo   = get_field('hero_titulo');
$hero_texto    = get_field('hero_texto');
$hero_imagen   = get_field('hero_imagen');

// === Campos del contenido ===
$trayectoria_titulo   = get_field('trayectoria_titulo');
$trayectoria_contenido = get_field('trayectoria_contenido');
$objetivos = get_field('objetivos'); 
// $objetivos = get_posts([
//     'post_type' => 'objetivo',
//     'posts_per_page' => -1,
//     'orderby' => 'menu_order',
//     'order' => 'ASC'
// ]);

?>

<!-- HERO -->
<div class="hero">
    <div class="content">
        <?php if ($hero_titulo): ?>
            <h1><?php echo esc_html($hero_titulo); ?></h1>
        <?php endif; ?>

        <?php if ($hero_texto): ?>
            <p><?php echo esc_html($hero_texto); ?></p>
        <?php endif; ?>
    </div>

    <div class="fondo">
        <?php if ($hero_imagen): ?>
            <img src="<?php echo esc_url($hero_imagen['url']); ?>" alt="<?php echo esc_attr($hero_imagen['alt']); ?>">
        <?php endif; ?>
    </div>
</div>
<!-- FIN HERO -->


<!-- QUE ES -->
<div class="ssmf que">

    <!-- BOTON SUPLEMENTO -->
    <!-- <div class="botonsuplemento">
        <?php 
        // ya lo tienes hecho, aquí solo lo cargas como enlace o campo si lo deseas
        //get_template_part('template-parts/boton', 'suplemento'); 
        ?>
    </div> -->
    <!-- FIN BOTON SUPLEMENTO -->
    <!-- BOTON SUPLEMENTO -->
    <?php get_template_part('includes/bloque', 'boton-suplemento'); ?>
    <!-- FIN BOTON SUPLEMENTO -->

    <!-- MIGAS -->
    <div class="breadcrumb">
        <p><a href="<?php echo home_url(); ?>">SSMF</a> - Zer da San Sebastián Moda Festival</p>
    </div>
    <!-- FIN MIGAS -->

    <div class="contenido">
        <?php if ($trayectoria_titulo): ?>
            <h2><?php echo esc_html($trayectoria_titulo); ?></h2>
        <?php endif; ?>

        <?php if ($trayectoria_contenido): ?>
            <div class="texto"><?php echo wp_kses_post($trayectoria_contenido); ?></div>
        <?php endif; ?>

        <?php if ($objetivos): ?>
            <h2>Helburuak</h2>
            <?php foreach ($objetivos as $obj): ?>
                    <article class="objetivo">
                        <?php if (has_post_thumbnail($obj->ID)): ?>
                            <figure>
                                <?php echo get_the_post_thumbnail($obj->ID, 'full'); ?>
                            </figure>
                        <?php endif; ?>
                        <div class="datos">
                            <div class="info">
                                <h3><?php echo esc_html(get_the_title($obj->ID)); ?></h3>
                                <p><?php echo esc_html(wp_strip_all_tags($obj->post_content)); ?></p>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
        <?php endif; ?>
    </div>
    <!-- LOCALIZACIONES -->
    <?php get_template_part('includes/bloque', 'localizaciones'); ?>
    <!-- FIN LOCALIZACIONES -->

</div>
<!-- FIN QUE ES -->




<?php get_footer(); ?>



