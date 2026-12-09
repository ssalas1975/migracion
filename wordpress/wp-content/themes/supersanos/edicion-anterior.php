<!–?php /* Template Name: Edición anterior */ ?–>
<?php get_header(); ?>
<div class="vrecipes">
	<div class="bases">
		<div class="title">
			<h1 class="item-title"><?php the_title(); ?> <?php bloginfo('name'); ?></h1>
		</div>
		<?php the_content() ?>   
	</div>
</div>
<?php get_footer(); ?>