<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<div class="sidebar-detalle-coche parallax-window _parallax-page" data-parallax="scroll" data-image-src="<?php echo get_stylesheet_directory_uri(); ?>/img/bgListCoches.jpg">
		<?php the_title( '<h1 class="_title">', '</h1>' ); ?>
 		<?php the_content(); ?>
 		<?php require( dirname( __FILE__ )."/../partial_templates/ranking.php"); ?>
	</div>
	<div id="block-sidebar">
		<?php dynamic_sidebar( 'sidebar-after-jurado' ); ?>
	</div>
</article>