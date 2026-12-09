<?php get_header(); ?>
<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
<?php putRevSlider('home-top', 'homepage'); ?>
<div class="supersanos-content">
	<?php the_content(); ?>
</div>
<?php putRevSlider('home-nottop', 'homepage'); ?>
<?php endwhile; endif;?>
<?php
	$args = array (
      'post_type' => 'receta',
      'post_status ' => 'publish',
      'meta_key'   => 'validada',
      'meta_value'   => true,
	  'posts_per_page'=> 5,
	  'order'=>'DESC',
      'orderby'=>'ID'
   );

   $the_query =  new WP_Query( $args );
?>
<?php if( $the_query->have_posts() ): ?>
<div class="home-ultimas-videorecetas">
	<h2 class="item-title">Últimas Videorecetas</h2>
	<div class="swiper-container">
        <div class="swiper-wrapper">
			<?php while( $the_query->have_posts() ) : $the_query->the_post(); ?>
			<div class="swiper-slide last-videoreceta">
				<div class="img-destacada">
					<?php if( !empty( get_field('video_id') ) ) : ?>
						<?php $videoid = get_field('video_id'); ?>
						<?php echo do_shortcode('[vcbc videoid="'.$videoid.'" medio="vcbc_59d21554218aa"]'); ?>
					<?php endif; ?>
				</div>
				<h3 class="receta-name">
					<a href="<?php the_permalink(); ?>" class="receta-name-link"><?php the_title(); ?></a>
				</h3>
				<span class="receta-team"><?php the_field('nombre_del_equipo'); ?></span>
				<span class="receta-votes"><span class="recetas-votes-number"><?php the_field('votos'); ?></span> votos</span>
				<button class="btn btn-votar" data-id="<?php the_ID();?>">Votar</button>
			</div>
			<?php endwhile; ?>
		</div>
		<!-- Add Pagination -->
        <!-- div class="swiper-pagination"></div -->
        <!-- Add Arrows -->
	</div>
	<?php echo do_shortcode('[contact-form-7 id="123" title="Formulario de votación"]'); ?>
    <div class="swiper-button-next"></div>
    <div class="swiper-button-prev"></div>
</div>
<?php endif; ?>
<?php wp_reset_postdata(); ?>
<hr class="dotted-separator" />
<div class="home-last-news">
	<h2 class="item-title">Últimas Noticias</h2>
	<div class="swiper-container">
		<div class="swiper-wrapper">
	    	<?php 
	    		include('vendor/feed.php');//archivo donde este el class 
				$rss = new RssReader ("//www.abc.es/rss/feeds/abc_Supersanos.xml"); 
				$i = 0;
				foreach ($rss->get_items () as $item) :
	    			if( $i < 5 ) :
	    	?>
			<div class="swiper-slide last-news">
				<div class="img-destacada"></div>
				<h3 class="post-name">
					<a href="<?php echo $item->get_url(); ?>" target="_blank" class="post-name-link"><?php echo $item->get_title(); ?></a>
				</h3>
				<span class="post-excerpt"><?php echo htmlspecialchars_decode( limit_string( $item->get_description() , 185 ) ) ?></span>
			</div>
				<?php endif; ?>
			<?php endforeach; ?>
		</div>
	</div>
	<div class="swiper-button-next"></div>
    <div class="swiper-button-prev"></div>
    <a href="<?php echo bloginfo('url'); ?>/noticias/" class="read-more">Ver más</a>
</div>
<div class="calendario-container">
	<span class="calendario__title">&nbsp;</span>
	<div class="calendario-inner">
<?php 
$patro = query_posts( 
	array( 'posts_per_page' => -1, 
		   'post_status' => 'publish',
		   'post_type' => 'calendario'
	) 
);
if ( count( $patro ) ) : foreach( $patro as $post_last ) : setup_postdata($post_last); ?>
	<article class="calendario-item">
		<h5 class="calendario-item__title">Calendario</h5>
		<div class="calendario-item__content"><?php the_content($post_last->ID); ?></div>
	</article>
	<?php wp_reset_postdata(); ?>
<?php endforeach; endif;?>
	</div>
</div>
<?php get_footer(); ?>