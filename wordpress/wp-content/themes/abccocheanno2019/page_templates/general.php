<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
    <div id="sticker-social-header" class="sticker-button-container">
        <a href="#" class="ico-red ico-facebook"></a>
        <a href="#" class="ico-red ico-twitter"></a>
        <a href="#" class="ico-red ico-mail"></a>
    </div>

	<?php dynamic_sidebar( 'sidebar-before-page' ); ?>
	<div id="content-detalle-page" class="generic">
		<div class="entry">
			<div class="title-container">
				<?php the_title( '<h1 class="page-title">', '</h1>' ); ?>
			</div>
	 		<?php the_content(); ?>
		</div>
	</div>
	<div id="block-sidebar">
		<?php dynamic_sidebar( 'sidebar-after-page' ); ?>
	</div>
</article>