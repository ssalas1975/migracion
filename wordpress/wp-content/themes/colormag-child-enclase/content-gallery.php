<?php
/**
 * The template used for displaying page content in gallery-page.php
 *
 * @package ThemeGrill
 * @subpackage ColorMag
 * @since ColorMag 1.0
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<?php do_action( 'colormag_before_post_content' ); ?>

	<header class="entry-header">
            <h2 class="entry-title">
               <a href="<?php the_permalink() ?>"><?php the_title(); ?></a>
            </h2>
	</header>

	<div class="entry-content clearfix">
		<?php the_content(); ?>
                <?php get_template_part( 'children', 'posts' ); ?>
	</div>

	<?php do_action( 'colormag_after_post_content' ); ?>
</article>

