<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

	<?php dynamic_sidebar( 'sidebar-before-page' ); ?>
	<div id="content-detalle-page">
 		<?php the_content(); ?>
	</div>
	<div id="block-sidebar">
		<?php dynamic_sidebar( 'sidebar-after-page' ); ?>
	</div>
</article>