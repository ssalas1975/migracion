<div id="candidatos-widget">
	<?php if ( is_page('votar') ): ?>
	<span class="title-candidatos">Votar</span>
	<?php else: ?>	
	<span class="title-candidatos">Candidatos</span>
	<?php endif; ?>
	<div class="row-candidatos">
	<?php

		$query = new WP_Query( array ( 'post_type' => 'coche', 'showposts' => 150, 'orderby' => 'title', 'order' => 'ASC' ) );
		while ( $query->have_posts() ) :
			$query->the_post(); 
			if ( has_post_thumbnail() ) {
			   $thumbnail = wp_get_attachment_image_src( get_post_thumbnail_id( $post->ID ), 'full' );
			   //echo '<pre>';print_r( $thumbnail ); die();
			}
		?>
		<div class="coche-candidato<?php if ( is_page(array('votar')) || is_front_page() ): ?> votacion<?php endif; ?><?php if(get_post_custom_values('coche_activo_votacion')[0] == false ){ echo " eliminado";} ?>">
			<a href="<?php echo get_permalink(); ?>" class="inner-candidato">
				<?php if( !empty( $thumbnail ) ): ?>
				<div class="img-container">
					<img loading="lazy" src="<?php echo $thumbnail[0]; ?>" class="imagen-coche" />
				</div>
				<?php endif; ?>
	        	<h2 class="coche-nombre">
	        		<a class="candidato-titulo" href="<?php echo get_permalink(); ?>"><?php the_title(); ?></a>
	        	</h2>
	        	<?php if ( is_page(array('votar')) || is_front_page() ): ?>
	        	<div class="botonera">
		        	<?php if( get_post_custom_values('coche_activo_votacion')[0] == false ): ?>
		        	<span class="detalle-eliminado">Coche<br />eliminado</span>
		        	<?php endif; ?>
                    <a href="<?php echo get_permalink(); ?>" class="btn-ficha">Ver ficha técnica</a>
		        	<span class="btn-votar" style="display:block;">Votar</span>
		        	<p class="vuelve-manana" style="display:none;">Vuelve a votar en 24 h</p>
		        	<!-- <a href="#" class="detalle-coche">Ver coche</a> -->
		        	<!-- <a href="#" class="btn-votar">Votar</a> -->
		        	<div class="cuna-votado"  alt="" style="display:none;"></div>
		        </div>
		        <?php endif; ?>
	        	<!-- span class="votado">Votado</span -->
	    	</a>
	    </div>
	<?php endwhile; ?>
	</div>
</div>