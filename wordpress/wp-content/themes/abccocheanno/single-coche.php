<?php get_header(); ?>
	
	<?php while ( have_posts() ) : the_post(); ?>
	<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
		<div id="header-detalle-coche" class="entry-header parallax-window"  data-parallax="scroll" data-image-src="<?php echo wp_get_attachment_url(  get_post_custom_values('imagen_cabecera_parallax')[0] ); ?>">
			<div id="vote-item-header" class="vote-button-container">
				<?php the_title( '<span class="vote-text">', '</span>' ); ?>
				<span class="vote-text"><?php echo get_post_custom_values('segunda_linea_boton')[0]; ?></span>
				<span class="vote-text"><?php echo get_post_custom_values('tercera_linea_boton')[0]; ?></span>
			</div>
			<div class="inner">			
				<div class="column-left">
					<div class="coche-data">
						<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
						<h2 class="subtitle"><?php echo get_post_custom_values('subtitulo_coche')[0]; ?></h2>
					</div>
					<div class="video-coche-container">
						<?php if( empty( get_post_custom_values('imagen_360')[0] ) ): ?>
						<?php echo get_post_custom_values('video_cabecera')[0]; ?>
						<?php else: ?>
						<p style="padding: 0; font-size: 0.8em">Arrastre la foto para girarlo en 360</p>
						<div id="panorama360"></div>
						<input id="panoramaRange" type="range" min="1" max="36" step="1" value="1" />
						<script type="text/javascript">
							$(document).ready(function(){
								var panorama = new Array();
								var _width = (window.innerWidth > 0) ? window.innerWidth : screen.width;
								var _in_width  = 0;
								var _in_height = 0;
								if( _width < 820 ){
									_in_width  = 290 ;
									_in_height = 165 ;
								}else{
									_in_width  = 642;
									_in_height = 361;
								}
								<?php 
									$info 	  = pathinfo( wp_get_attachment_url( get_post_custom_values('imagen_360')[0] ) );
									$namebase = str_replace('_1', '_', $info['filename'] );
									$ext      = $info['extension'];
									$dir      = $info['dirname'];

									for( $i = 1; $i <= 36; $i++  ):
										echo ';panorama.push("'.$dir.'/'.$namebase.$i.'.'.$ext.'");';
									endfor;
								?>
								$("#panorama360").spritespin({
									animate  : false,
									behavior : 'drag',
									height   : _in_height,
									width    : _in_width,
									source   : panorama
								});
								var apiSprite = $("#panorama360").spritespin("api");
								$('#panoramaRange').on('change', function(){
									if( apiSprite.currentFrame() < ( parseInt( $(this).val() ) - 1 ) ){
										apiSprite.playTo( parseInt( $(this).val() ) - 1 );
									}else{
										apiSprite.updateFrame( parseInt( $(this).val() ) - 1 );
									}
								});
							});
						</script>
						<?php endif; ?>
					</div>
				</div>
				<div class="column-right">
					<div class="links-detalle-coche">
						<ul class="link-container">
							<?php if( !empty( get_post_custom_values('comparador_coche')[0] ) ): ?><li><a id="link-comparador" href="<?php echo get_post_custom_values('comparador_coche')[0]; ?>">Comparador</a></li><?php endif; ?>
							<?php if( !empty( get_post_custom_values('configurador_coche')[0] ) ): ?><li><a id="link-configurador" href="<?php echo get_post_custom_values('configurador_coche')[0]; ?>">Configurador</a></li><?php endif; ?>
							<?php if( !empty( get_post_custom_values('prueba_coche')[0] ) ): ?><li><a id="link-conduccion" href="<?php echo get_post_custom_values('prueba_coche')[0]; ?>" target="_blank">Prueba de conducción</a></li><?php endif; ?>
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
		</div>

		<div id="content-detalle-coche">
			<div class="entry ficha-tecnica">
				<h2 class="ficha-tecnica-title">Ficha técnica</h2>
				<?php the_title( '<h3 class="coche-title">', '</h3>' ); ?>
				<?php echo get_post_custom_values('ficha_tecnica')[0]; ?>
				<?php if( !empty( get_post_custom_values('ficha_tecnica_avanzada')[0] ) ): ?>
					<p><a href="#" id="load-more-ficha" class="load-more">Ver más</a></p>
					<div id="ficha-avanzada">
						<?php echo get_post_custom_values('ficha_tecnica_avanzada')[0]; ?>
					</div>
				<?php endif; ?>
			</div>
			<div class="gallery-container">
		 		<?php the_content(); ?>
		 	</div>
		</div>
		<div class="sidebar-detalle-coche parallax-window" data-parallax="scroll" data-image-src="<?php echo get_stylesheet_directory_uri(); ?>/img/bgListCoches.jpg">
		 	<?php if( !empty( get_post_custom_values('imagen_360')[0] ) ): ?>
			 	<div class="video_container_after_gallery"><?php echo get_post_custom_values('video_cabecera')[0]; ?></div>
			<?php endif; ?>
			<?php dynamic_sidebar( 'sidebar-after-gallery-post' ); ?>
			<div class="detalle-candidatos">
				<?php require( dirname( __FILE__ )."/partial_templates/candidatos-widget.php"); ?>
			</div>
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
		</div>
	</article>
	<?php endwhile;	?>
<?php get_footer(); ?>