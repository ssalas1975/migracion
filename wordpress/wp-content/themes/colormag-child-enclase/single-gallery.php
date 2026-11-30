<?php
/**
 * Theme Single Gallery Post Section for our theme.
 *
 * @package ThemeGrill
 * @subpackage ColorMag
 * @since ColorMag 1.0
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<?php do_action( 'colormag_before_post_content' ); ?>

   <div class="article-content clearfix">

   <?php if( get_post_format() ) { get_template_part( 'inc/post-formats' ); } ?>

   <?php colormag_colored_category(); ?>

      <header class="entry-header">
   		<h1 class="entry-title">
   			<?php the_title(); ?>
   		</h1>
   	</header>

   	<?php colormag_entry_meta(); ?>

   	<div class="entry-content clearfix">
   		<?php
   			the_content();

/* Time to create a new loop that pulls out  the first 7 image attachments for this post */
                        $args        = array('post_type' => 'attachment', 'post_parent' => $post->ID);
                        $attachments = get_posts($args);
                            if ($attachments) { ?>
                            <div id="thumbs" class="pic_list">
                                <ul class="thumbs">
                                <?php foreach ( $attachments as $attachment ) {
                                    $image_attributes = wp_get_attachment_image_src( $attachment->ID, 'medium' );
                                    echo '<li><div class="subgallery"><h4>';
//                                    echo '<a href="'.get_permalink($attachment).'">';
                                    echo $attachment->post_title;
//                                    echo '</a>';
                                    echo '</h4><a class="thumb" href="';
                                    echo $image_attributes[0];
                                    echo '">';
                                    echo wp_get_attachment_image( $attachment->ID, 'thumbnail' );
                                    echo '</a>';
                                    echo '<p>'.$attachment->post_content.'</p>';
                                    echo '</div></li>'; ?>
                                <?php } ?>
                                </ul>
                            </div>
                            <?php }
                            get_template_part('inc/children-posts');

   			wp_link_pages( array(
   				'before'            => '<div style="clear: both;"></div><div class="pagination clearfix">'.__( 'Pages:', 'colormag' ),
   				'after'             => '</div>',
   				'link_before'       => '<span>',
   				'link_after'        => '</span>'
   	      ) );
   		?>
   	</div>

   </div>

	<?php do_action( 'colormag_after_post_content' ); ?>
</article>