<?php
  $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
  $archive_args = array(
    post_type => 'post',
    'posts_per_page'=> 3,
    'paged' => $paged
  );
  $archive_query = new WP_Query( $archive_args );
?>
<?php $date_old = "";?>
<?php while ( $archive_query->have_posts() ) : $archive_query->the_post();?>
<div class="news-content">
  <div class="news-grid">
    <div class="news-image">
      <div class="image">
        <?php the_post_thumbnail(); ?>
      </div>  
    </div>
    <div class="news-description">
      <div class="titulo-news">
        <article <?php post_class();?>>
          <a href="<?php echo the_permalink(); ?>"><?php the_title(); ?></a>
        </article>
      </div>
      <div class="description">
        <p><?php echo get_first_paragraph(); ?>...</p>
      </div>
    </div>
  </div>
</div>
<hr class="dotted-separator" /> 
<?php $date_old = $date_new;?>
<?php endwhile;?>
<?php wp_reset_postdata();?>
 
 <?php
 echo get_next_posts_link( 'Anterior', $archive_query->max_num_pages );
 echo get_previous_posts_link( 'Siguiente');
 ?>