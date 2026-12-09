<?php get_header(); ?>
<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
<div class="final">
	<span class="item-title"><?php the_title(); ?></span>
	<span class="date"><?php echo get_field('fecha-finalistas'); ?><span>
</div>
<div class="final-content">
		<div class="final-des">
			<img src="<?php echo get_field('imagen_promocional-finalistas'); ?>" width="768" alt="Paris">
			<p><?php echo get_field('texto_finalista'); ?></p>
		</div>
		<div class="final-list"><?php echo get_field('lista_finalistas'); ?></div>
<hr class="dotted-separator" />
</div>
<?php endwhile; endif;?>
<?php get_footer(); ?>