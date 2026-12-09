<div class="sidebar-detalle-coche parallax-window home-detalle" data-parallax="scroll" data-image-src="<?php echo get_stylesheet_directory_uri(); ?>/img/bgListCoches.jpg">
	<?php require( dirname( __FILE__ )."/candidatos-widget.php"); ?>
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