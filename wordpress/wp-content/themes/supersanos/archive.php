<!-?php /* Template Name: noticias */ ?->
<?php get_header(); ?>
<div class="news">
  <div class="news-title">
    <span class="item-title"><strong>Noticias</strong></span>
  </div>
  <hr class="dotted-separator" />
		<?php

		include('vendor/feed.php');//archivo donde este el class 
		$rss = new RssReader ("//www.abc.es/rss/feeds/abc_Supersanos.xml"); 
		foreach ($rss->get_items () as $item) :
      ?>
      <div class="news-content">
	  <div class="news-grid">
	    <div class="news-image">
	      <!-- div class="image">
	        <?php the_post_thumbnail(); ?>
	      </div -->  
	    </div>
	    <div class="news-description">
	      <div class="titulo-news">
	        <article class="post type-post status-publish format-standard hentry category-sin-categoria">
	          <a href="<?php echo $item->get_url(); ?>" target="_blank"><?php echo $item->get_title(); ?></a>
	          <span class="subido-news">Publicada: <?php $post_date = get_the_date( 'd/m/Y' ); echo $post_date; ?></span>
	        </article>
	      </div>
	      <div class="description">
	        <p><?php echo htmlspecialchars_decode( limit_string( $item->get_description() , 325 ) ) ?></p>
	      </div>
	    </div>
	  </div>
	</div>
	<hr class="dotted-separator" /> 
<?php endforeach; ?>
</div>
</div>
<?php get_footer(); ?>