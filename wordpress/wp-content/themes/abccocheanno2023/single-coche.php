<?php get_header(); ?>
	
	<?php while ( have_posts() ) : the_post(); ?>
	<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
		<div id="header-detalle-coche" class="entry-header parallax-window"  data-parallax="scroll" data-image-src="<?php echo wp_get_attachment_url(  get_post_custom_values('imagen_cabecera_parallax')[0] ); ?>">

            <div id="sticker-social-header" class="sticker-button-container">
                <a class="ico-red ico-mail" data-voc-vtm-info="sticky-mail" data-voc-vtm-id="compartirrrss" href="mailto:?subject=Mejor Coche de Año 2020&body=<?php echo get_site_url() . '/?' . urlencode($urlParams); ?>"></a>
                <span class="ico-red ico-facebook voc-share-fb" data-voc-vtm-id="compartirrrss" data-voc-vtm-info="sticky-facebook"></span>
                <span class="ico-red ico-twitter voc-share-tw" data-voc-vtm-id="compartirrrss" data-voc-vtm-info="sticky-twitter"></span>
                <a href="#" class="ico-red ico-whatsapp voc-share-wa" data-voc-vtm-id="compartirrrss" data-voc-vtm-info="sticky-whatsapp"></a>
            </div>

	<!-- PRESENTACION COCHE -->
			<div class="inner">
                <div class="coche-data" id="titulo-coche">
                    <div>
                    <?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
                    <h2 class="subtitle"><?php echo get_post_custom_values('subtitulo_del_coche')[0]; ?></h2>
                    </div>
                    <div>
                        <?php
                        $rutaImgCoche = get_post_custom_values('ruta_imagen_junto_a_texto')[0];
                        if( isset($rutaImgCoche) && !empty($rutaImgCoche) ){
                        ?>
                        <img loading="lazy" src="<?php echo $rutaImgCoche; ?>" alt="">
                        <?php
                        }
                        ?>
                    </div>
                </div>
				<!-- slider coche -->
                <div id="content-detalle-coche" class="gallery-sin-bg">
                    <div class="gallery-container">
                        <?php the_content(); ?>
                    </div>
                </div>
				<!-- end -->
				<div id="social-ficha" class="sticker-button-container">
	                <a href="#" class="ico-red ico-facebook"></a>
	                <a href="#" class="ico-red ico-twitter"></a>
	                <a href="#" class="ico-red ico-mail"></a>
            	</div>

				<div class="detalle">
						<h2 class="title-detalle">
							Descripción del vehículo
							<!-- <a href="#" class="ico-red ico-share share-button">comparte</a> -->
						</h2>
						<?php echo get_post_custom_values('descripcion_larga')[0]; ?>
                        <span id="btn-votar-detail" style="display:block;">Votar</span>
                        <span id="btn-votado-detail" style="display:none;">Vuelve a votar en 24 h</span>
				</div>
			</div>
	<!-- END -->
		</div>


	<!-- 	FICHA TECNICA -->
	<div id="content-detalle-coche">

		<div class="father-content-video-ficha">
			<div class="column-left">
				 <div class="video_container_after_gallery"><?php echo get_post_custom_values('video_cabecera')[0]; ?></div>
			</div>
			<div class="column-right">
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
			</div>
		</div>
	</div>
	<!-- END -->

        <?php
        /*
         * <div class="sidebar-detalle-coche parallax-window" data-parallax="scroll" data-image-src="<?php echo get_stylesheet_directory_uri(); ?>/img/bgListCoches.jpg">
			<div class="inner" id="ranking-ficha">
				<div class="title-ranking">Ranking</div>
				<div id="widget-container-ranking">
					<?php dynamic_sidebar( 'sidebar-table-post' ); ?>
				</div>
				<div class="robapaginas">
					<?php dynamic_sidebar( 'sidebar-robapaginas-post' ); ?>
				</div>
			</div>
            <?php dynamic_sidebar( 'sidebar-after-gallery-post' ); ?>
		</div>
         */
        ?>
		<div id="block-sidebar">
			<?php dynamic_sidebar( 'sidebar-after-page' ); ?>
		</div>
	</article>
	<?php endwhile;	?>
<?php get_footer(); ?>