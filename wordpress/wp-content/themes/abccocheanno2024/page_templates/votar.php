<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
    <div id="sticker-social-header" class="sticker-button-container">
        <a class="ico-red ico-mail" data-voc-vtm-info="sticky-mail" data-voc-vtm-id="compartirrrss" href="mailto:?subject=Mejor Coche de Año 2020&body=<?php echo get_site_url() . '/?' . urlencode($urlParams); ?>"></a>
        <span class="ico-red ico-facebook voc-share-fb" data-voc-vtm-id="compartirrrss" data-voc-vtm-info="sticky-facebook"></span>
        <span class="ico-red ico-twitter voc-share-tw" data-voc-vtm-id="compartirrrss" data-voc-vtm-info="sticky-twitter"></span>
        <a href="#" class="ico-red ico-whatsapp voc-share-wa" data-voc-vtm-id="compartirrrss" data-voc-vtm-info="sticky-whatsapp"></a>
    </div>
	<div id="block-sidebar">
        <?php the_content(); ?>
		<?php dynamic_sidebar( 'sidebar-before-votar' ); ?>
	</div>
	<?php require( dirname( __FILE__ )."/../partial_templates/candidatos.php"); ?>
	<div id="block-sidebar">
		<?php dynamic_sidebar( 'sidebar-after-votar' ); ?>
	</div>
</article>