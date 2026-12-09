<?php get_header(); ?>
<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
	<?php
		$postType = get_post_type();
		$postid = get_the_ID(); 
	?>
	<?php the_title() ?>
	<?php the_content() ?>
<?php endwhile; endif;?>
<?php get_footer(); ?>