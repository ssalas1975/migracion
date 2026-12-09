<?php get_header(); ?>
	
	<?php while ( have_posts() ) : the_post(); ?>
	<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
		<?php /* div id="header-detalle-coche" class="entry-header parallax-window"  data-parallax="scroll" data-image-src="<?php echo wp_get_attachment_url(  get_post_custom_values('imagen_cabecera_parallax')[0] ); ?>">
			<div class="inner">			
				<div class="column-left">
					<div class="coche-data">
						<span id="vote-item-header" class="vote-button">Votar</span>
						<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
						<h2 class="subtitle"><?php echo get_post_custom_values('subtitulo_coche')[0]; ?></h2>
					</div>
					<div class="video-coche-container">
						<?php echo get_post_custom_values('video_cabecera')[0]; ?>
					</div>
				</div>
				<div class="column-right">
					<div class="links-detalle-coche">
						<ul class="link-container">
							<li><a id="link-comparador" href="">Comparador</a></li>
							<li><a id="link-configurador" href="">Configurador</a></li>
							<li><a id="link-conduccion" href="">Prueba de conducción</a></li>
						</ul>
					</div>
					<div class="detalle">
						<h2 class="title-detalle">
							Descripción del vehículo
							<a href="#" class="ico-red ico-share share-button">comparte</a>
						</h2>
						<?php echo get_post_custom_values('descripcion_larga')[0]; ?>
					</div>
				</div>
			</div>
		</div*/ ?>

		<? /* div id="content-detalle-home">
			<div class="entry home-entry">
				<?php the_title( '<h3 class="coche-title">', '</h3>' ); ?>
				<?php echo get_post_custom_values('ficha_tecnica')[0]; ?>
				<p><a href="#" id="load-more-ficha" class="load-more">Ver más</a></p>
				<div id="ficha-avanzada">
					<?php echo get_post_custom_values('ficha_tecnica_avanzada')[0]; ?>
				</div>
			</div>
			<div class="gallery-container">
		 		<?php the_content(); ?>
		 	</div>
		</div>
		<div class="sidebar-detalle-coche parallax-window" data-parallax="scroll" data-image-src="<?php echo get_stylesheet_directory_uri(); ?>/img/bgListCoches.jpg">
			<?php dynamic_sidebar( 'sidebar-after-gallery-home' ); ?>
			<div class="inner">
				<div class="title-ranking">Ranking</div>
				<div id="widget-container-ranking">
					<?php dynamic_sidebar( 'sidebar-table-post' ); ?>
				</div>
				<div class="robapaginas">
					<?php dynamic_sidebar( 'sidebar-robapaginas-post' ); ?>
				</div>
			</div>
		</div>
		<div id="block-sidebar">
			<?php dynamic_sidebar( 'sidebar-after-post' ); ?>
		</div */ ?>
	</article>
<?php /* 
<pre>Helper:
<?php print_r( get_post_custom_keys() ); ?></pre> */?>
	<?php endwhile;	?>
<?php get_footer(); ?>