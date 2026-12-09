<?php
/**
 * Template Name: confirm register
 */
$e = $_GET['e'];
$u = $_GET['u'];
echo 'EVENTO '.$e;
update_user_meta( $u, 'inscripcionevento', $e );
get_header('confirm');
?>
<div id="content" class="<?php if( isset($layout_sidebar) && $layout_sidebar ) : ?>content-with-<?php echo esc_attr( $layout_sidebar ); endif; ?>">
	<div class="blog-single blog-style-large">
		<?php
			if ( have_posts() ) :
				while ( have_posts() ) : the_post();

					get_template_part( 'content', 'format-'.get_post_format() );

                endwhile;
            endif;
        ?>
    </div>
</div>
<?php get_footer(); ?>
