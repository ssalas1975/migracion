<?php get_header(); ?>
<div class="vrecipes">
	<div class="vrecipes-search">
	<span class="item-title"><strong>Videorecetas Supersanos III Edición</strong></span>
		<div class="vrecipes-search-form">
			<form role="search" method="get" id="searchform" action="<?php echo home_url( '/' ); ?>">
				<input type="text" value="" name="s" id="s" />
				<input type="hidden" name="post_type" value="receta" /> <!-- // hidden 'products' value -->
				<input type="submit" id="searchsubmit" value="" />
			</form>
		</div>
	</div>
	<?php 
	  
	  $totales = $count_posts = wp_count_posts( 'receta' )->publish;
	  //echo "Totales: ".$totales."<br />";

	  $paged = (get_query_var('page')) ? get_query_var('page') : 1;
	  $args = array (
	      'post_type' => 'receta',
	      'post_status ' => 'publish',
	      'meta_key'   => 'validada',
	      'meta_value'   => true,
		  'posts_per_page'=> 5,
	      'paged' => $paged,
		  'order'=>'DESC',
          'orderby'=>'ID'
	   );

	  $the_query =  new WP_Query( $args );
	  $nuevas = (3*$paged);
	  //echo "Nuevas : ".$nuevas."<br />";
	?>
	<?php if( $the_query->have_posts() ): ?>
		<?php while( $the_query->have_posts() ) : $the_query->the_post(); ?>
		<?
		$permalink = get_permalink();
		if( strpos($permalink, "supersanos3ed.abc.es") > 0 )
		{
			$permalink = str_replace("supersanos3ed.abc.es", "www.abc.es/familia/supersanos/concurso", $permalink);
		}
		?>
	<hr class="dotted-separator" />
	<div class="vrecipes-content">
		<div class="vrecipes-image">
			<?php if( !empty( get_field('video_id') ) ) : ?>
				<?php $videoid = get_field('video_id'); ?>
				<?php echo do_shortcode('[vcbc videoid="'.$videoid.'" medio="vcbc_59d21554218aa"]'); ?>
			<?php endif; ?>
			<button class="btn btn-votar" data-id="<?php the_ID();?>">Votar</button>
		</div>	
		<div class="vrecipes-description">
			<div class="titulo">
				<div class="titulo-des">
					<p><a href="<?php echo $permalink; ?>"><?php the_title(); ?></a></p>
				</div>
				<div class="titulo-des">
					<p class="titulodes">Por: <?php the_field('nombre_del_equipo'); ?></p>
					<p class="titulodes">Subido el: <?php the_time("d/m/Y"); ?></p>
				</div>
			</div>
			<div class="votos">
				<p>Votos</p>
				<span class="numvotos"><?php the_field('votos'); ?></span>
			</div>
			<div class="description">
				<p><?php //echo get_first_paragraph(); ?></p>
				<a href="<?php echo $permalink; ?>">Ver receta completa</a>
			</div>
			<div class="compartir">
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
	</div>
	<?php endwhile; ?>
	<?php echo do_shortcode('[contact-form-7 id="123" title="Formulario de votación"]'); ?>
	<?
		$bloginfo_url = get_bloginfo('url');
		if( strpos($bloginfo_url, "supersanos3ed.abc.es") > 0 )
		{
			$bloginfo_url = str_replace("supersanos3ed.abc.es", "www.abc.es/familia/supersanos/concurso", $bloginfo_url);
		}
	?>
	<hr class="dotted-separator" />
	<div class="vm">
		<?php //echo $nuevas." : ".$totales; ?>
		<?php if( $nuevas <= $totales ) : ?>
		<span><a href="<?php echo $bloginfo_url; ?>?post_type=receta&page=<?php echo $paged+1; ?>">Ver más</a></span>
		<?php endif; ?>
	</div>
<?php endif; ?>
</div>
<?php get_footer(); ?>