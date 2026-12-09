<div class="block-sidebar">
	<?php dynamic_sidebar( 'sidebar-after-candidatos' ); ?>
</div>
<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
    <div id="sticker-social-header" class="sticker-button-container">
        <a href="#" class="ico-red ico-facebook"></a>
        <a href="#" class="ico-red ico-twitter"></a>
        <a href="#" class="ico-red ico-mail"></a>
    </div>
    <?php the_content(); ?>
	<?php require( dirname( __FILE__ )."/../partial_templates/candidatos.php"); ?>
</article>
<div class="block-sidebar">
	<?php dynamic_sidebar( 'sidebar-after-page' ); ?>
</div>