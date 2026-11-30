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
                    <p class="date"><?php echo esc_html($fecha_obj->format('d/m/Y')); ?></p>
                <?php endif; ?>


				<h1><?php the_title(); ?></h1>
				<p><?php the_content(); ?></p>
			</div>
			<div class="fondo">
                <?php 
                $fondo = get_field('imagen_de_fondo');
                if ($fondo): ?>
                    <img src="<?php echo esc_url($fondo); ?>" alt="Fondo desfile" title="Fondo desfile">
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
			<p><a href="<?php echo home_url(); ?>">SSMF</a> - DESFILES</p>
		</div>
		<!--FIN MIGAS-->

		<!--PARTICIPANTES-->
		<div class="ponencias">
			<h2>Participantes</h2>

            <?php 
            $participantes = get_field('participantes'); // campo ACF tipo Relación o Post Object
            if ($participantes && is_array($participantes)): ?>
                <?php foreach ($participantes as $participante): 
                        $personas = get_field('personas', $participante->ID); // relación participante → personas ?>
                		<article>
                            <?php
                             $foto = get_field('foto', $participante->ID); ?>
                            <?php if ($foto): ?> 
                            <figure><img src="<?php echo esc_url($foto); ?>" alt="desfile" title="Desfile"/></figure>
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
                                    <p><?php echo get_field('descripcion', $participante->ID); ?></p>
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
                                                            <img src="<?php echo esc_url($foto); ?>" alt="<?php echo esc_attr($nombre); ?>" class="foto-ponente" />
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
                                            <p>Colabora:</p>
                                            <img src="<?php echo esc_url($logo_colaborador); ?>" alt="Colabora" title="Colabora">
                                        </div>
                                <?php endif; ?>

                            </div>      
                        </article>
                    <?php endforeach; ?>    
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