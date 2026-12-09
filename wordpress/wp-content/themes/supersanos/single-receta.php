<?php get_header(); ?>
<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
<div class="recipes">
	<div class="recipes-tit">
		<h1 class="title">
			<span class="item-title"><strong><?php the_title(); ?></strong></span>
		</h1>
		<div class="subido">
			<span class="subido-autor">Por: <?php echo get_field('nombre_del_equipo'); ?></span> 
			<span class="subido-fecha">Subido el: <?php the_time("d/m/Y"); ?></span>
		</div>
	</div>
	<div class="recipes-content">
		<div class="recipes-image">
			<?php if( !empty( get_field('video_id') ) ) : ?>
				<?php $videoid = get_field('video_id'); ?>
				<?php echo do_shortcode('[vcbc videoid="'.$videoid.'" medio="vcbc_59d21554218aa"]'); ?>
			<?php endif; ?>
		</div>
		<div class="recipes-ingred">
			<div class="recipes-vsec">
				<div class="recipes-votos">
					<p>Votos</p>
					<span class="numvotos"><?php echo get_field('votos'); ?></span>
					<?php echo do_shortcode('[contact-form-7 id="123" title="Formulario de votación"]'); ?>
				</div>			
				<div class="recipes-votar">
					<button class="btn btn-votar" data-id="<?php the_ID();?>">Votar</button>
				</div>
				<div class="recipes-compartir">
					<?php 
					if ( get_the_ID() == 23 ): $voc_s3 = 'inscripcion'; 
					elseif( get_the_ID() == 74 ): $voc_s3 = 'bases'; 
					elseif( is_post_type_archive('receta') ): $voc_s3 = 'videorecetas'; 
					elseif( is_singular('receta') ): $voc_s3 = 'videorecetas'; 
					elseif( is_home('receta') ): $voc_s3 = 'portadilla'; 
					else : $voc_s3 = 'portadilla';  
					endif; ?>
					<span> Compartir </span>
					<a class="face" href="https://www.facebook.com/sharer/sharer.php?u=<?php the_permalink(); ?>&#ns_campaign=rrss-inducido&ns_mchannel=abc-es&ns_source=fb&ns_linkname=<?php echo $voc_s3; ?>&ns_fee=0  ">Share on Facebook</a>
					<a class="twit" href="https://twitter.com/home?status=Participa y gana un viaje para toda la familia en la III Edición de ABC Supersanos, concurso de cocina saludable para que padres e hijos preparen recetas sanas, ricas y divertidas <?php the_permalink(); ?>&#ns_campaign=rrss-inducido&ns_mchannel=abc-es&ns_source=tw&ns_linkname=<?php echo $voc_s3; ?>&ns_fee=0 ">Share on Twitter</a>
					<a class="mail" href="mailto:?&body=%20Concurso%20de%20cocina%20saludable%20ABC%20Supersanos%20<?php the_permalink(); ?>&#ns_campaign=rrss-inducido&ns_mchannel=abc-es&ns_source=mail&ns_linkname=<?php echo $voc_s3; ?>&ns_fee=0 ">Send Email</a>
				</div>
			</div>
			<div class="ingred">
				<div class="titulo-ing">
					<span>Ingredientes de la receta</span>
				</div>
				<div class="ing">
					<?php echo get_field('ingredientes'); ?>
				</div>
			</div>
			<div class="recipes-description">
				<span class="item-title">Preparación</span>
				<?php echo get_field('preparacion'); ?>
			</div>
		</div>
	</div>
</div>
<?php endwhile; ?>
<?php endif;?>
<?php get_footer(); ?>