<?php get_header(); ?>

	<div id="content" class="narrowcolumn">
	
	<?php if (have_posts()) : ?>

		<?php while (have_posts()) : the_post(); ?>

			<div class="post" id="post-<?php the_ID(); ?>">
                <div class="post-top">
                    <div class="post-title">
                    	<h2><a href="<?php the_permalink() ?>" rel="bookmark" title="Permanent Link to <?php if ( function_exists('the_title_attribute')) the_title_attribute(); else the_title(); ?>"><?php the_title(); ?></a></h2>
                        <h3>
                        	Archivado en (<span><?php the_category(', ') ?></span>) por <span><?php the_author() ?></span> el <?php the_time('d-m-Y') ?>
                        </h3>
						<?php if ( function_exists('the_tags')) the_tags('<h4>Archivado en: <span>', ', ', ' </span></h4>'); ?>
                    </div>
                </div>

				<div class="entry clear">
					<?php the_content('Leer el resto de este post'); ?>
				</div>

                <div class="postmetadata">
                    <div class="alignleft">
						<?php comments_popup_link('<span>0</span> Comentarios', '<span>1</span> Comentario', '<span>%</span> Comentarios'); ?>
                    </div>
                    <div class="alignright">
                    	<?php edit_post_link('Editar', '', '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'); ?>
                        <a class="readmore" href="<?php the_permalink() ?>" ><span>Leer m&aacute;s</span></a>
                    </div>
                </div>
			</div>

		<?php endwhile; ?>

		<div class="navigation">
			<div class="alignleft"><?php next_posts_link('Entradas antiguas') ?></div>
			<div class="alignright"><?php previous_posts_link('Nuevas entradas') ?></div>
		</div>

	<?php else : ?>

		<h2 class="center">No encontrado</h2>
		<p class="center">Lo sentimos, no se ha encontrado nada aqu&iacute;</p>
		<?php include (TEMPLATEPATH . "/searchform.php"); ?>

	<?php endif; ?>

	</div>

<?php get_footer(); ?>
