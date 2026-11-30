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
                    <img src="<?php echo esc_url($fondo); ?>" alt="" >
                <?php endif; ?>  
			  

  
			</div>
		</div>
		<!--FIN HERO-->

<div class="ssmf desfile">  
        <!-- BOTON SUPLEMENTO -->
        <?php get_template_part('includes/bloque', 'boton-suplemento'); ?>
        <!-- FIN BOTON SUPLEMENTO -->

		<!--MIGAS-->
		<div class="breadcrumb">
			<p><a href="<?php echo home_url(); ?>">SSMF</a> - DESFILEAK</p>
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
                             $foto = get_field('foto', $participante->ID); ?>
                            <?php if ($foto): ?> 
                            <figure><img src="<?php echo esc_url($foto); ?>" alt="" /></figure>
                            <?php endif; ?>

                            <div class="datos">
                                <?php 
                                $hora = get_field('hora_inicio', $participante->ID);
                                if ($hora): ?>
                                    <p class="hora"><?php echo esc_html($hora); ?></p>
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
                                    <!-- personas -->
                                        <?php if ($personas): ?>
                                            <div class="ponentes">
                                                <?php foreach ($personas as $ponente): 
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
                                $logo_colaborador = get_field('logo_colaborador', $participante->ID);
                                if ($logo_colaborador): ?>
                                        <div class="colaborador">
                                            <p>Impulsa:</p>
                                            <img src="<?php echo esc_url($logo_colaborador); ?>" alt="" >
                                        </div>
                                <?php endif; ?>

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
    


</div>




    <?php endwhile; ?>
</main>
<?php get_footer(); ?>