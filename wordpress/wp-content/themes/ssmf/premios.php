<?php
/*
Template Name: Premios
*/
get_header();

// === Campos del Hero ===
$hero_titulo   = get_field('titulo');
$hero_texto    = get_field('descripcion');
$hero_imagen   = get_field('imagen_apertura');
$premios = get_field('premios'); 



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


<!-- PREMIOS -->
<div class="ssmf desfile">
    <!-- BOTON SUPLEMENTO -->
    <?php get_template_part('includes/bloque', 'boton-suplemento'); ?>
    <!-- FIN BOTON SUPLEMENTO -->

    <!-- MIGAS -->
    <div class="breadcrumb">
        <p><a href="<?php echo home_url(); ?>">SSMF</a> - PREMIOS</p>
    </div>
    <!-- FIN MIGAS -->

    <div class="ponencias">


        <?php if ($premios): ?>
            <?php foreach ($premios as $obj): 
                
                $premiados = get_field('premiados',$obj->ID);
                ?>
                    
                    <article>
                        <?php if (has_post_thumbnail($obj->ID)): ?>
                            <figure>
                                <?php echo get_the_post_thumbnail($obj->ID, 'full'); ?>
                            </figure>
                        <?php endif; ?>
                        <div class="datos">
                            <div class="info">
                                <h3><?php echo esc_html(get_the_title($obj->ID)); ?></h3>
                                <h4><?php echo esc_html(get_field('subtitulo',$obj->ID)); ?></h4>
                                <p><?php echo esc_html(wp_strip_all_tags($obj->post_content)); ?></p>
                                <?php if ($premiados): ?>
                                    <div class="ponentes">
                                    <?php foreach ($premiados as $premiado): 
                                         $foto = get_field('foto', $premiado->ID);
                                        ?>
                                            <div>
                                            <figure><img src="<?php echo esc_url($foto); ?>" alt="<?php echo esc_html(get_the_title($premiado->ID)); ?>" ></figure>
                                            <p><strong><?php echo esc_html(get_the_title($premiado->ID)); ?></strong><br>
                                                <?php echo esc_html(get_field('cargo_profesion',$premiado->ID)); ?>
                                                </p>
                                            </div>
                                    <?php endforeach; ?>
                                    </div>        
                                <?php endif; ?>    

                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
        <?php endif; ?>
    </div>


</div>
<!-- FIN PREMIOS -->




<?php get_footer(); ?>



