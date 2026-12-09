<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

	<?php dynamic_sidebar( 'sidebar-before-page' ); ?>
	<div id="content-detalle-page" class="generic">
		<div class="entry">
			<div class="title-container">
				<?php the_title( '<h1 class="page-title">', '</h1>' ); ?>
			</div>
	 		<?php the_content(); ?>
		</div>
	</div>
	<?php require( dirname( __FILE__ )."/../partial_templates/ranking.php"); ?>
	<div id="block-sidebar">
		<?php dynamic_sidebar( 'sidebar-after-page' ); ?>
	</div>
</article>