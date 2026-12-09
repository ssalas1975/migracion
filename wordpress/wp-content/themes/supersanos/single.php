<?php get_header(); ?>
<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
<div class="recipes">
	<div class="recipes-tit">
		<h1 class="title">
			<span class="item-title"><strong><?php the_title(); ?></strong></span>
		</h1>
	</div>
	<div class="recipes-content">
		<div class="recipes-image">
			<?php the_post_thumbnail(); ?>
		</div>
	</div>
	<div class="recipes-description">
		<?php the_content(); ?>
	</div>
<hr class="dotted-separator" />
</div>
<?php endwhile; endif;?>
<?php get_footer(); ?>