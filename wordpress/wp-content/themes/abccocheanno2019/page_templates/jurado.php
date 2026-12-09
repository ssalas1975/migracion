<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
    <div id="sticker-social-header" class="sticker-button-container">
        <a href="#" class="ico-red ico-facebook"></a>
        <a href="#" class="ico-red ico-twitter"></a>
        <a href="#" class="ico-red ico-mail"></a>
    </div>

    <div class="sidebar-detalle-coche parallax-window _parallax-page" data-parallax="scroll" data-image-src="<?php echo get_stylesheet_directory_uri(); ?>/img/bgListCoches.jpg">
		<?php the_title( '<h1 class="_title">', '</h1>' ); ?>
        <?php remove_filter( 'the_content', 'wpautop' ); ?>
 		<?php the_content(); ?>
	</div>
	<div id="block-sidebar">
		<?php dynamic_sidebar( 'sidebar-after-jurado' ); ?>
	</div>
</article>