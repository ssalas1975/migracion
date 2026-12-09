<?php get_header(); ?>
	
	<?php while ( have_posts() ) : the_post(); ?>
	<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

		<?php dynamic_sidebar( 'rev-slider-page' ); ?>

        <div id="sidebar_patrocinadores_top">
            <?php dynamic_sidebar( 'sidebar-very-top' ); ?>
        </div>
        <div id="sticker-social-header-home" class="sticker-button-container">
            <a class="ico-red ico-mail" data-voc-vtm-info="sticky-mail" data-voc-vtm-id="compartirrrss" href="mailto:?subject=Mejor Coche de Año 2020&body=<?php echo get_site_url() . '/?' . urlencode($urlParams); ?>"></a>
            <span class="ico-red ico-facebook voc-share-fb" data-voc-vtm-id="compartirrrss" data-voc-vtm-info="sticky-facebook"></span>
            <span class="ico-red ico-twitter voc-share-tw" data-voc-vtm-id="compartirrrss" data-voc-vtm-info="sticky-twitter"></span>
            <a href="#" class="ico-red ico-whatsapp voc-share-wa" data-voc-vtm-id="compartirrrss" data-voc-vtm-info="sticky-whatsapp"></a>
        </div>
		<div id="content-detalle-home">
			<div class="entry home-entry">
				<div class="title-container">
					<?php the_title( '<h1 class="home-title">', '</h1>' ); ?><a href="#" class="ico-red ico-share share-button">comparte</a>
				</div>
		 		<?php the_content(); ?>
			</div>
			<div class="gallery-container">
				<?php dynamic_sidebar( 'sidebar-after-home' ); ?>
		 	</div>
		</div>
		<?php require("partial_templates/candidatos.php"); ?>
		<div id="block-sidebar">
			<?php dynamic_sidebar( 'sidebar-after-post' ); ?>
		</div>
	</article>
	<?php endwhile;	?>
<?php get_footer(); ?>