<div class="rrss">
	<?php 
	if ( get_the_ID() == 23 ): $voc_s3 = 'inscripcion'; 
	elseif( get_the_ID() == 74 ): $voc_s3 = 'bases'; 
	elseif( is_post_type_archive('receta') ): $voc_s3 = 'videorecetas'; 
	elseif( is_singular('receta') ): $voc_s3 = 'videorecetas'; 
	elseif( is_home('receta') ): $voc_s3 = 'portadilla'; 
	else : $voc_s3 = 'portadilla'; 
	endif; ?>
	<a class="face" target="_blank" href="https://www.facebook.com/sharer/sharer.php?u=<?php the_permalink(); ?>&#ns_campaign=rrss-inducido&ns_mchannel=abc-es&ns_source=fb&ns_linkname=<?php echo $voc_s3; ?>&ns_fee=0">Facebook</a>
	<a class="twit" target="_blank" href="https://twitter.com/home?status=Participa y gana un viaje para toda la familia en la III Edición de ABC Supersanos, concurso de cocina saludable para que padres e hijos preparen recetas sanas, ricas y divertidas <?php the_permalink(); ?>&#ns_campaign=rrss-inducido&ns_mchannel=abc-es&ns_source=tw&ns_linkname=<?php echo $voc_s3; ?>&ns_fee=0">Twitter</a>
	<a class="mail" target="_blank" href="mailto:?subject=Participa y gana un viaje para toda la familia en la III Edición de ABC Supersanos, concurso de cocina saludable para que padres e hijos preparen recetas sanas, ricas y divertidas <?php the_permalink(); ?>">Mail</a>
	<a class="whatsapp" data-action="share/whatsapp/share" target="_blank" href="whatsapp://send?text=Participa y gana un viaje para toda la familia en la III Edición de ABC Supersanos, concurso de cocina saludable para que padres e hijos preparen recetas sanas, ricas y divertidas <?php the_permalink(); ?>">Mail</a>
	<?php /* a class="gp" href="<?php echo bloginfo('url'); ?>">Google+</a>
	<a class="pin" href="<?php echo bloginfo('url'); ?>">Pinterest</a>
	<a class="isn" href="<?php echo bloginfo('url'); ?>">Instagram</a>
	<a class="yt" href="<?php echo bloginfo('url'); ?>">YouTube</a */ ?>
</div>
<div class="inscription-pat">
	<span class="item-title"><strong>Y todo, gracias a nuestro patrocinador.</strong></span>
	<div class="patrocinadores">
<?php 
$patro = query_posts( 
	array( 'posts_per_page' => -1, 
		   'post_status' => 'publish',
		   'post_type' => 'patrocinadores'
	) 
);
if ( count( $patro ) ) : foreach( $patro as $post_last ) : setup_postdata($post_last); ?>
	<?php
		$postType = get_post_type($post_last->ID);
		$postid = get_the_ID($post_last->ID);
	?>
		<div class="patrocinador__img">
			<?php echo get_the_post_thumbnail($post_last->ID); ?>
		</div>
		<?php 
		$video = get_field('video');
		if( !empty( $video ) ) : 
		?>
		<?php the_field('video', $post_last->ID); ?>
		<h5 class="patrocinador__video"><?php the_field('nombre_video', $post_last->ID); ?></h5>
		<?php the_field('descripcion_video', $post_last->ID); ?>
		<?php endif; ?>
		<?php wp_reset_postdata(); ?>
<?php endforeach; endif;?>
	</div>
</div>

<footer class="main-footer">
	<div class="inner">
		<div class="footer-row">
			<div class="data-abc">
				<a class="logo-abc" href="//www.abc.es">ABC</a>
				Copyright @ DIARIO ABC S.L.
			</div>
			<nav class="widget-container">
				<?php if ( function_exists('dynamic_sidebar') ) : ?>
					<?php dynamic_sidebar('sidebar-1'); ?>
				<?php endif; ?>
			</nav>
		</div>
	</div>
</footer>
<script>
	var themeURI = '<?php echo get_stylesheet_directory_uri(); ?>';
</script>
<link rel="stylesheet" href="<?php echo get_stylesheet_directory_uri(); ?>/css/swiper.min.css">
<script src="<?php echo get_stylesheet_directory_uri(); ?>/js/app.js" async></script>
<script type="text/javascript">_satellite.pageBottom();</script>
<?php wp_footer(); ?>
<script>
	Voonto.ready.then(function(app) {
		app.when('consent:advertising').then(function(result) {
			window.googletag.pubads().setRequestNonPersonalizedAds(result ? 0 : 1);
		});
		app.on('consent:updated:advertising', function(event, result) {
			window.googletag.pubads().setRequestNonPersonalizedAds(result ? 0 : 1);
		});
	});
</script>
</body>
</html>