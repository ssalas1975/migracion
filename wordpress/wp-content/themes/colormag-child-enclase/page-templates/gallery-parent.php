<?php
/**
 * Template Name: Galleries Parent Page Template
 *
 * Displays the Galleries Page Template of the theme.
 *
 * @package ThemeGrill
 * @subpackage ColorMag
 * @since ColorMag 1.0
 */
?>

<?php get_header(); ?>

<?php do_action('colormag_before_body_content'); ?>
<div id="primary" class="archive">
    <div id="content" class="clearfix">
        <?php do_action('colormag_before_post_content'); ?>

        <h1 class="entry-title">
            <?php the_title(); ?>
        </h1>
        
        <?php the_content() ?>

        <?php
//            $images = get_children(array(
//                'post_parent'   => $post->ID,
//                'post_type'     => 'attachment',
//            ));
//
//            if ($images) {
//                foreach ($images as $attachment_id => $attachment) {
//                    echo wp_get_attachment_image($attachment_id, 'full');
//                    echo '<br>';
//                    echo $attachment->post_excerpt;
//                    echo '<br>';
//                    echo $attachment->post_content;
//
//                }
//            }
        ?>

        <?php
        $paged       = (get_query_var('paged')) ? get_query_var('paged') : 1;
        $attachments = array(
            'post_type' => 'page',
            'post_status' => array('publish', 'draft', 'inherit'),
            'numberposts' => -1,
            'posts_per_page' => 21,
            'paged' => $paged,
            'orderby' => 'title',
            'order' => 'ASC',
            'post_parent' => $post->ID,
        );

        query_posts($attachments); ?>
        <div class="article-container">
        <?php
        if (have_posts()) : while (have_posts()) : the_post();
                ?>

                <?php $attachment_post = get_post($attachment->ID); ?>

                <article id="post-<?php the_ID(); ?>" class="post type-post">
                    <header class="entry-header">
                        <h4 class="entry-title">
                            <a href="<?php the_permalink($attachment->ID) ?>"><?php echo get_the_title($attachment->ID); ?></a>
                        </h4>
                    </header>
                    <style>img {border: 1px solid rgb(211, 211, 211);padding: 5px;}</style>
                    <?php echo wp_get_attachment_image($attachment->ID, 'thumbnail'); ?>
                    <p><?php echo $attachment_post->post_content ?></p>
                </article>
            <?php endwhile;
        else:
            ?>

            No hay galerías

        <?php endif; ?>
        </div>
        <div class="pagination" style="display:block;clear: both;">
        <?php echo paginate_links(); ?>
        </div>

        <?php
            wp_reset_query();
            get_template_part( 'inc/parent', 'page' );
        ?>
    </div><!-- #content -->
</div><!-- #primary -->

<?php colormag_sidebar_select(); ?>

<?php do_action('colormag_after_body_content'); ?>

<?php get_footer(); 
