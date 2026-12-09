<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<div id="block-sidebar">
		<?php dynamic_sidebar( 'sidebar-before-votar' ); ?>
	</div>
	<div class="sidebar-detalle-coche parallax-window home-detalle" data-parallax="scroll" data-image-src="<?php echo get_stylesheet_directory_uri(); ?>/img/bgListCoches.jpg">
		<?php require( dirname( __FILE__ )."/../partial_templates/candidatos.php"); ?>
	</div>
	<div id="block-sidebar">
		<?php dynamic_sidebar( 'sidebar-after-votar' ); ?>
	</div>
</article>