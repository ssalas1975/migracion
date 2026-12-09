<div class="block-sidebar">
	<?php dynamic_sidebar( 'sidebar-after-candidatos' ); ?>
</div>
<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<?php require( dirname( __FILE__ )."/../partial_templates/candidatos.php"); ?>
</article>
<div class="block-sidebar">
	<?php dynamic_sidebar( 'sidebar-after-page' ); ?>
</div>