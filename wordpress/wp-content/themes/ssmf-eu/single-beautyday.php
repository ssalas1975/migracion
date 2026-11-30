<?php get_header(); ?>
<main>
    <?php while (have_posts()) : the_post(); ?>

        <!--HERO-->
		<div class="hero">
			<div class="content">
                <?php 
                $fecha = get_field('fecha');
                if ($fecha): ?>
                    <?php    
                        $fecha_obj = DateTime::createFromFormat('Ymd', $fecha); 
                     ?>
                    <p class="date"><?php echo esc_html($fecha_obj->format('Y/m/d')); ?></p>
                <?php endif; ?>


				<h1><?php the_title(); ?></h1>
				<p><?php the_content(); ?></p>
			</div>
                <div class="fondo">
                    <?php 
                    $fondo = get_field('imagen_de_fondo');
                    if ($fondo) {
                        echo '<img src="' . esc_url($fondo) . '" alt="" >';
                    } elseif (has_post_thumbnail()) {
                        the_post_thumbnail('full', ['alt' => get_the_title(), 'title' => get_the_title()]);
                    }
                    ?>
                </div>
		</div>
		<!--FIN HERO-->

        <div class="ssmf beauty">  
                <!-- BOTON SUPLEMENTO -->
                <?php get_template_part('includes/bloque', 'boton-suplemento'); ?>
                <!-- FIN BOTON SUPLEMENTO -->

                <!--MIGAS-->
                <div class="breadcrumb">
                    <p><a href="<?php echo home_url(); ?>">SSMF</a> - BEAUTY DAYS</p>
                </div>
                <!--FIN MIGAS-->

                <!--PARTICIPANTES-->
                <div class="ponencias">
                    

                    <?php 
                    $participantes = get_field('participantes'); // campo ACF tipo Relación o Post Object
                    if ($participantes && is_array($participantes)): ?>
                        <h2>Parte hartzaileak</h2>
                        <?php foreach ($participantes as $participante): 
                                $personas = get_field('personas', $participante->ID); // relación participante → personas ?>
                                <article>
                                    <?php
                                    
                                    // Obtener imagen ACF
                                    $foto_acf = get_field('foto', $participante->ID);

                                    // Obtener imagen destacada
                                    $foto_destacada = get_the_post_thumbnail_url($participante->ID, 'full');

                                    // Determinar qué imagen mostrar (prefiere ACF, si no existe, la destacada)
                                    $imagen_final = $foto_acf ? $foto_acf : $foto_destacada;
                                    //$foto = get_field('foto', $participante->ID); ?>
                                    <?php if ($imagen_final): ?> 
                                    <figure>
                                        <?php if (is_array($imagen_final) && isset($imagen_final['url'])): ?>
                                            <img src="<?php echo esc_url($imagen_final['url']); ?>" alt="<?php echo esc_attr(get_the_title($participante->ID)); ?>" />
                                        <?php else: ?>
                                            <img src="<?php echo esc_url($imagen_final); ?>" alt="<?php echo esc_attr(get_the_title($participante->ID)); ?>" />
                                        <?php endif; ?>
                                    </figure>
                                    <?php endif; ?>

                                    <div class="datos">
                                        <?php
                                        $fecha_participante = get_field('fecha', $participante->ID);
                                        if ($fecha_participante){
                                            $fecha_participante_obj = DateTime::createFromFormat('Ymd', $fecha_participante); 
                                        }
                                            
                                        
                                        $hora = get_field('hora_inicio', $participante->ID);
                                        $hora_fin = get_field('hora_fin', $participante->ID);
                                        if ($hora): ?>
                                            <p class="hora"><?php echo esc_html($hora); ?>
                                            -<?php if ($hora_fin): ?>
                                            <?php echo esc_html($hora_fin); ?>
                                            <?php endif; ?>     
                                        </p>
                                        <?php endif; ?> 

                                    
                                        <div class="info">
                                            <h3><?php echo get_the_title($participante->ID); ?></h3>
                                            <h4><?php echo get_field('titulo', $participante->ID); ?></h4>
                                            <?php 
                                            // $descripcion = get_field('descripcion', $participante->ID);
                                            // echo $descripcion;
                                            ?>
                                            <?php
                                                $descripcion = apply_filters('the_content', get_post($participante->ID)->post_content);
                                                echo $descripcion;
                                            ?>
        
                                        </div>


                                    </div>      
                                </article>
                        <?php endforeach; ?>
                    <?php else: ?>
                            <?php $texto_informativo =  get_field('texto_informativo');  ?>                            
                            <div class="info">
                                <?php echo wp_kses_post($texto_informativo); ?>
                            </div>            
                    <?php endif; ?>        

                </div>
                <!--FIN participanteS-->

                <!--LOCALIZACION-->
            <?php get_template_part('includes/bloque', 'localizacion'); ?>
            
                <!--FIN LOCALIZACION-->
            
                        <?php
                        // Obtener el campo ACF tipo oEmbed
                        //$video = get_field('video_embebido'); // usa el "name" que diste al campo en ACF

                        if ($video) : ?>
                            <!-- <div class="video-embed">
                                <?php echo $video; ?>
                            </div> -->
                        <?php endif; ?>


                        <?php if ($video_file = get_field('video_file')) : ?>
                            <!-- <video controls width="100%">
                                <source src="<?php echo esc_url($video_file['url']); ?>" type="<?php echo esc_attr($video_file['mime_type']); ?>">
                                Tu navegador no soporta el elemento de vídeo.
                            </video> -->
                        <?php endif; ?>


        </div>




    <?php endwhile; ?>
</main>
<?php get_footer(); ?>