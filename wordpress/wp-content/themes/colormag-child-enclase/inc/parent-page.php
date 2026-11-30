<?php

$parent_id = wp_get_post_parent_id($post->ID);
$parent = get_post($parent_id);
?>
<h4 class="related-posts-main-title"><i class="fa fa-thumbs-up"></i><span><?php _e('Entrada Relacionada', 'colormag'); ?></span></h4>

<div class="related-posts clearfix">

    <div class="single-related-posts">

        <?php if (has_post_thumbnail($parent)): ?>
            <div class="related-posts-thumbnail">
                <a href="<?php the_permalink($parent); ?>" title="<?php $parent->post_title; ?>">
                    <?php the_post_thumbnail('colormag-featured-post-medium'); ?>
                </a>
            </div>
        <?php endif; ?>

        <div class="article-content">

            <h3 class="entry-title">
                <a href="<?php the_permalink($parent); ?>" rel="bookmark" title="<?php echo $parent->post_title; ?>"><?php echo $parent->post_title; ?></a>
            </h3><!--/.post-title-->

            <div class="below-entry-meta">
                <?php
                $time_string = '<time class="entry-date published" datetime="%1$s">%2$s</time>';
                $time_string = sprintf($time_string, esc_attr(get_the_date('c', $parent)), esc_html(get_the_date('', $parent))
                );
                printf(__('<span class="posted-on"><a href="%1$s" title="%2$s" rel="bookmark"><i class="fa fa-calendar-o"></i> %3$s</a></span>',
                        'colormag'), esc_url(get_permalink($parent)), esc_attr(get_the_time('', $parent)), $time_string
                );
                ?>
                <span class="byline"><span class="author vcard"><i class="fa fa-user"></i><a class="url fn n" href="<?php echo esc_url(get_author_posts_url(get_the_author_meta('ID'))); ?>" title="<?php echo $parent->post_author; ?>"><?php echo esc_html($parent->post_author); ?></a></span></span>

            </div>

        </div>

    </div><!--/.related-->

</div><!--/.post-related-->