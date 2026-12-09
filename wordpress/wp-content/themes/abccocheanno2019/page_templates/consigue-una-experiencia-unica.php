<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
    <div id="sticker-social-header" class="sticker-button-container">
        <a href="#" class="ico-red ico-facebook"></a>
        <a href="#" class="ico-red ico-twitter"></a>
        <a href="#" class="ico-red ico-mail"></a>
    </div>
	<?php dynamic_sidebar( 'sidebar-before-page' ); ?>
	<div id="content-detalle-page">
 		<?php the_content(); ?>
	</div>
	<div id="block-sidebar">
		<?php dynamic_sidebar( 'sidebar-after-page' ); ?>
	</div>
</article>