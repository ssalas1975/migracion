<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
    <div id="sticker-social-header" class="sticker-button-container">
        <a href="#" class="ico-red ico-facebook"></a>
        <a href="#" class="ico-red ico-twitter"></a>
        <a href="#" class="ico-red ico-mail"></a>
    </div>
	<div id="block-sidebar">
        <?php the_content(); ?>
		<?php dynamic_sidebar( 'sidebar-before-votar' ); ?>
	</div>
	<?php require( dirname( __FILE__ )."/../partial_templates/candidatos.php"); ?>
	<div id="block-sidebar">
		<?php dynamic_sidebar( 'sidebar-after-votar' ); ?>
	</div>
</article>