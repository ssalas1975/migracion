
<?php get_header(); ?>

	<div id="content" class="narrowcolumn">

		<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
		<div class="post-page" id="post-<?php the_ID(); ?>">
		<h2><?php the_title(); ?></h2>
			<div class="entry entry_page">
				<?php the_content('<p class="serif">Leer el resto de este post</p>'); ?>

				<?php wp_link_pages(array('before' => '<p><strong>P&aacute;gina:</strong> ', 'after' => '</p>', 'next_or_number' => 'number')); ?>

				<?php edit_post_link('Editar esta entrada.', '<br /><p>', '</p>'); ?>
			</div>
		</div>
		<?php endwhile; endif; ?>
	</div>

<?php get_footer(); ?>