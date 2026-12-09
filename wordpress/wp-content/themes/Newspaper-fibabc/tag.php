<?php
locate_template('includes/wp_booster/td_category_template.php', true);
get_header();
global $loop_module_id, $loop_sidebar_position, $post, $td_sidebar_position;
?>
    <div class="td-category-header td-container-wrap">
        <div class="td-container">
            <div class="td-crumb-container">
                <?php
                    $current_tag_name = single_tag_title( '', false );
                    echo td_page_generator::get_page_breadcrumbs(ucfirst($current_tag_name));
                ?>
            </div>
            <h1 class="entry-title td-page-title tag-title"><?php echo ucfirst($current_tag_name); ?></h1>
            <div class="td-pb-row" style="margin-top: 10px;">
                <?php
                switch ($loop_sidebar_position) {
                    default: //sidebar right
                        ?>
                        <div class="td-pb-span8 td-main-content" role="main">
                            <div class="td-ss-main-content">
                                <?php
                                if ( get_query_var('paged') ) {
                                    $paged = get_query_var('paged');
                                } elseif ( get_query_var('page') ) {
                                    $paged = get_query_var('page');
                                } else {
                                    $paged = 1;
                                }

                                $args = array(
                                    'posts_per_page' => 2,
                                    'post_type' => array('cortometrajes', 'icortos', '-60seg'),
                                    'paged' => $paged,
                                    'tag' => $current_tag_name
                                );

                                $query = new WP_Query( $args );

                                 if ( $query->have_posts() ) : ?>

                                    <!-- the loop -->
                                    <?php while ( $query->have_posts() ) : $query->the_post(); ?>
                                        <div class="td-block-span6">
                                            <div class="td_module_4 td_module_wrap td-animation-stack">
                                                <div class="td-module-image">
                                                    <div class="td-module-thumb">
                                                        <a href="<?php the_permalink(); ?>" rel="bookmark" class="td-image-wrap" title="<?php the_title(); ?>">
                                                            <img class="entry-thumb td-animation-stack-type0-1"
                                                                 src="<?php echo the_post_thumbnail_url(); ?>"
                                                                 alt="" title="<?php the_title(); ?>">
                                                            <span class="td-video-play-ico">
                                                                <img width="40" height="40"
                                                                     class="td-retina td-animation-stack-type0-1"
                                                                     src="<?php echo get_template_directory_uri() . '/images/icons/ico-video-large.png'; ?>"
                                                                     alt="video">
                                                            </span>
                                                        </a>
                                                    </div>
                                                    <a class="td-post-category"><?php echo get_post_type(); ?></a>
                                                </div>

                                                <h3 class="entry-title td-module-title">
                                                    <a href="<?php the_permalink(); ?>" rel="bookmark" title="<?php the_title(); ?>"><?php the_title(); ?></a>
                                                </h3>
                                                <div class="td-module-meta-info">
                                                    <span class="td-post-author-name"><a href="#"><?php echo CFS()->get( 'director' ); ?></a></span>
                                                    <a class="entry-category genero"><?php echo CFS()->get( 'genero' ); ?></a>
                                                </div>
                                                <div class="td-excerpt">
                                                    <?php echo acortarFrase(CFS()->get( 'sinopsis' ), 145); ?>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endwhile; ?>
                                    <!-- end of the loop -->
                                    <?php
                                    $total_pages = $query->max_num_pages;
                                    if($total_pages > 1){
                                        newspaper_custom_tag_pagination($current_tag_name, $total_pages);
                                    }
                                    ?>
                                    <?php wp_reset_postdata(); ?>

                                <?php else : ?>
                                    <p><?php esc_html_e( 'Sorry, no posts matched your criteria.' ); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="td-pb-span4 td-main-sidebar" role="complementary">
                            <div class="td-ss-main-sidebar">
                                <?php get_sidebar(); ?>
                            </div>
                        </div>
                        <?php
                        break;

                    case 'sidebar_left':
                        ?>
                        <div class="td-pb-span8 td-main-content <?php echo $td_sidebar_position; ?>-content" role="main">
                            <div class="td-ss-main-content">
                                <?php

                                if ( get_query_var('paged') ) {
                                    $paged = get_query_var('paged');
                                } elseif ( get_query_var('page') ) {
                                    $paged = get_query_var('page');
                                } else {
                                    $paged = 1;
                                }

                                $args = array(
                                    'posts_per_page' => 2,
                                    'post_type' => array('cortometrajes', 'icortos', '-60seg'),
                                    'paged' => $paged,
                                    'tag' => $current_tag_name
                                );

                                $query = new WP_Query( $args );

                                 if ( $query->have_posts() ) : ?>

                                <!-- the loop -->
                                <?php while ( $query->have_posts() ) : $query->the_post(); ?>
                                <div class="td-block-span6">
                                    <div class="td_module_4 td_module_wrap td-animation-stack">
                                        <div class="td-module-image">
                                            <div class="td-module-thumb">
                                                <a href="<?php the_permalink(); ?>" rel="bookmark" class="td-image-wrap" title="<?php the_title(); ?>">
                                                    <img class="entry-thumb td-animation-stack-type0-1"
                                                         src="<?php echo the_post_thumbnail_url(); ?>"
                                                         alt="" title="<?php the_title(); ?>">
                                                    <span class="td-video-play-ico">
                                                                <img width="40" height="40"
                                                                     class="td-retina td-animation-stack-type0-1"
                                                                     src="<?php echo get_template_directory_uri() . '/images/icons/ico-video-large.png'; ?>"
                                                                     alt="video">
                                                            </span>
                                                </a>
                                            </div>
                                            <a class="td-post-category"><?php echo get_post_type(); ?></a>
                                        </div>

                                        <h3 class="entry-title td-module-title">
                                            <a href="<?php the_permalink(); ?>" rel="bookmark" title="<?php the_title(); ?>"><?php the_title(); ?></a>
                                        </h3>
                                        <div class="td-module-meta-info">
                                            <span class="td-post-author-name"><a href="#"><?php echo CFS()->get( 'director' ); ?></a></span>
                                            <a class="entry-category genero"><?php echo CFS()->get( 'genero' ); ?></a>
                                        </div>
                                        <div class="td-excerpt">
                                            <?php echo acortarFrase(CFS()->get( 'sinopsis' ), 145); ?>
                                        </div>
                                    </div>
                                </div>
                                <?php endwhile; ?>
                                <!-- end of the loop -->
                                <?php
                                $total_pages = $query->max_num_pages;
                                if($total_pages > 1){
                                    newspaper_custom_tag_pagination($current_tag_name, $total_pages);
                                }
                                ?>
                                <?php wp_reset_postdata(); ?>

                                <?php else : ?>
                                <p><?php esc_html_e( 'Sorry, no posts matched your criteria.' ); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="td-pb-span4 td-main-sidebar" role="complementary">
                            <div class="td-ss-main-sidebar">
                                <?php get_sidebar(); ?>
                            </div>
                        </div>
                        <?php
                        break;

                    case 'no_sidebar':
                        td_global::$load_featured_img_from_template = 'td_1068x0';
                        ?>
                        <div class="td-pb-span12 td-main-content" role="main">
                            <div class="td-ss-main-content">
                                <?php
                                if ( get_query_var('paged') ) {
                                    $paged = get_query_var('paged');
                                } elseif ( get_query_var('page') ) {
                                    $paged = get_query_var('page');
                                } else {
                                    $paged = 1;
                                }

                                $args = array(
                                    'posts_per_page' => 2,
                                    'post_type' => array('cortometrajes', 'icortos', '-60seg'),
                                    'paged' => $paged,
                                    'tag' => $current_tag_name
                                );

                                $query = new WP_Query( $args );

                                if ( $query->have_posts() ) : ?>

                                    <!-- the loop -->
                                    <?php while ( $query->have_posts() ) : $query->the_post(); ?>
                                        <div class="td-block-span6">
                                            <div class="td_module_4 td_module_wrap td-animation-stack">
                                                <div class="td-module-image">
                                                    <div class="td-module-thumb">
                                                        <a href="<?php the_permalink(); ?>" rel="bookmark" class="td-image-wrap" title="<?php the_title(); ?>">
                                                            <img class="entry-thumb td-animation-stack-type0-1"
                                                                 src="<?php echo the_post_thumbnail_url(); ?>"
                                                                 alt="" title="<?php the_title(); ?>">
                                                            <span class="td-video-play-ico">
                                                                <img width="40" height="40"
                                                                     class="td-retina td-animation-stack-type0-1"
                                                                     src="<?php echo get_template_directory_uri() . '/images/icons/ico-video-large.png'; ?>"
                                                                     alt="video">
                                                            </span>
                                                        </a>
                                                    </div>
                                                    <a class="td-post-category"><?php echo get_post_type(); ?></a>
                                                </div>

                                                <h3 class="entry-title td-module-title">
                                                    <a href="<?php the_permalink(); ?>" rel="bookmark" title="<?php the_title(); ?>"><?php the_title(); ?></a>
                                                </h3>
                                                <div class="td-module-meta-info">
                                                    <span class="td-post-author-name"><a href="#"><?php echo CFS()->get( 'director' ); ?></a></span>
                                                    <a class="entry-category genero"><?php echo CFS()->get( 'genero' ); ?></a>
                                                </div>
                                                <div class="td-excerpt">
                                                    <?php echo acortarFrase(CFS()->get( 'sinopsis' ), 145); ?>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endwhile; ?>
                                    <!-- end of the loop -->
                                    <?php
                                    $total_pages = $query->max_num_pages;
                                    if($total_pages > 1){
                                        newspaper_custom_tag_pagination($current_tag_name, $total_pages);
                                    }
                                    ?>
                                    <?php wp_reset_postdata(); ?>

                                <?php else : ?>
                                    <p><?php esc_html_e( 'Sorry, no posts matched your criteria.' ); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php
                        break;

                }
                ?>
            </div> <!-- /.td-pb-row -->
        </div> <!-- /.td-container -->
    </div> <!-- /.td-main-content-wrap -->

<?php

get_footer();