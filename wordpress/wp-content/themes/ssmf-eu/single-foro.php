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
                if ($fondo): ?>
                    <img src="<?php echo esc_url($fondo); ?>" alt="">
                <?php endif; ?>  
			  
			</div>
		</div>
		<!--FIN HERO-->
	
    
<div class="ssmf jornada">  
        <!-- BOTON SUPLEMENTO -->
        <?php get_template_part('includes/bloque', 'boton-suplemento'); ?>
        <!-- FIN BOTON SUPLEMENTO -->
		<!--MIGAS-->
		<div class="breadcrumb">
			<p><a href="<?php echo home_url(); ?>">SSMF</a> - FOROAK</p>
		</div>
		<!--FIN MIGAS-->


		<!--PONENCIAS-->
		<div class="ponencias">
			

            <?php 
            $ponencias = get_field('ponencias'); // campo ACF tipo Relación o Post Object
            if ($ponencias && is_array($ponencias)): ?>
                <h2>Hitzaldiak</h2>
                <!-- <h2>Ponencias relacionadas</h2>
                <ul class="lista-ponencias">
                    <?php //foreach ($ponencias as $ponencia): ?>
                        <li>
                            <a href="<?php // echo get_permalink($ponencia->ID); ?>">
                                <?php // echo get_the_title($ponencia->ID); ?>
                            </a>
                        </li>
                    <?php //endforeach; ?>
                </ul> -->
                <?php foreach ($ponencias as $ponencia): 
                        $ponentes = get_field('ponentes', $ponencia->ID); // relación ponencia → personas ?>
                		<article>
                            <?php 
                            $hora_inicio = get_field('hora_inicio', $ponencia->ID);
                            $hora_fin = get_field('hora_fin', $ponencia->ID);
                            if ($hora_inicio): ?>
                                <p class="hora"><?php echo esc_html($hora_inicio); ?>
                                <?php if ($hora_fin): ?> - <?php echo esc_html($hora_fin); ?>
                                <?php endif; ?>     
                                </p>
                            <?php endif; ?> 

                            
                            <div class="info">
                                <h3><?php echo get_the_title($ponencia->ID); ?></h3>
                                <h4><?php echo get_field('titulo', $ponencia->ID); ?></h4>
                                <?php
                                $contenido = apply_filters('the_content', get_post($ponencia->ID)->post_content);
                                echo $contenido;
                                ?>
                                <!-- Ponentes -->
                                    <?php if ($ponentes): ?>
                                        <div class="ponentes">
                                            <?php foreach ($ponentes as $ponente): 
                                                $nombre = get_the_title($ponente->ID);
                                                $foto = get_field('foto', $ponente->ID);
                                                $cargo = get_field('cargo_profesion', $ponente->ID);
                                                ?>
                                                <div>
                                                    <?php if ($foto): ?>
                                                        <figure><img src="<?php echo esc_url($foto); ?>" alt="<?php echo esc_attr($nombre); ?>" class="foto-ponente" /></figure>
                                                    <?php endif; ?>
                                                    <p><strong><?php echo esc_html($nombre); ?></strong><br>
                                                    <?php echo esc_html($cargo); ?>
                                                    </div>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>


                            </div>
                            <?php 
                            $logo_colaborador = get_field('logo_colaborador', $ponencia->ID);
                            if ($logo_colaborador): ?>
                                    <div class="colaborador">
                                        <p>Impulsa:</p>
                                        <img src="<?php echo esc_url($logo_colaborador); ?>" alt="">
                                    </div>
                            <?php endif; ?>


                        </article>
                    <?php endforeach; ?>
            <?php else: ?>

                     <?php $texto_informativo =  get_field('texto_informativo');  ?>
                     
                        <div class="info">
                        <?php echo wp_kses_post($texto_informativo); ?>
                        </div>
                              
            <?php endif; ?>        

		</div>
		<!--FIN PONENCIAS-->

		<!--LOCALIZACION-->
    <?php get_template_part('includes/bloque', 'localizacion'); ?>
    
		<!--FIN LOCALIZACION-->
    
</div>

<?php endwhile; ?>
</main>

<?php get_footer(); ?>