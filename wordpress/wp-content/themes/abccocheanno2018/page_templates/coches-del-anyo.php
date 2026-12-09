<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
    <div id="sticker-social-header" class="sticker-button-container">
        <a href="#" class="ico-red ico-facebook"></a>
        <a href="#" class="ico-red ico-twitter"></a>
        <a href="#" class="ico-red ico-mail"></a>
    </div>
	<?php dynamic_sidebar( 'sidebar-before-premio' ); ?>
	<div id="content-detalle-page">
		<div class="entry">
			<div class="title-container">
				<?php the_title( '<h1 class="page-title">', '</h1>' ); ?>
			</div>
	 		<?php the_content(); ?>
		</div>
	</div>
	<div class="sidebar-detalle-coche parallax-window _parallax-page" data-parallax="scroll" data-image-src="<?php echo get_stylesheet_directory_uri(); ?>/img/bgListCoches1.jpg">
		<?php dynamic_sidebar( 'sidebar-after-premio' ); ?>
	</div>
	<div id="block-sidebar">
		<?php dynamic_sidebar( 'sidebar-after-premio-white' ); ?>
	</div>
</article>