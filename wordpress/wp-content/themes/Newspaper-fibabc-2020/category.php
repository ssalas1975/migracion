<?php
/*  ----------------------------------------------------------------------------
    the blog index template
 */

get_header();

global $loop_module_id, $loop_sidebar_position;

$current_category_id = get_query_var('cat');
$current_category_obj = get_category($current_category_id);


//read the per category setting
$tdc_layout = td_util::get_category_option($current_category_id, 'tdc_layout');//swich by RADU A, get_tax_meta($cur_cat_id, 'tdc_layout');
$tdc_sidebar_pos = td_util::get_category_option($current_category_id, 'tdc_sidebar_pos');////swich by RADU A,  get_tax_meta($cur_cat_id, 'tdc_sidebar_pos');

// sidebar position used to align the breadcrumb on sidebar left + sidebar first on mobile issue
$td_sidebar_position = '';
if($loop_sidebar_position == 'sidebar_left') {
	$td_sidebar_position = 'td-sidebar-left';
}

//set the template id, used to get the template specific settings
$template_id = 'category';

//prepare the loop variables

$loop_module_id = td_util::get_option('tds_' . $template_id . '_page_layout', 1); //module 1 is default
$loop_sidebar_position = td_util::get_option('tds_' . $template_id . '_sidebar_pos'); //sidebar right is default (empty)

//override the category global template with the category specific settings
if (!empty($tdc_layout)) {
    $loop_module_id = $tdc_layout;
}

if (!empty($tdc_sidebar_pos)) {
    $loop_sidebar_position = $tdc_sidebar_pos;
}

// sidebar position used to align the breadcrumb on sidebar left + sidebar first on mobile issue
$td_sidebar_position = '';
if($loop_sidebar_position == 'sidebar_left') {
	$td_sidebar_position = 'td-sidebar-left';
}

// make the category pulldown filter list to be equal
td_js_buffer::add_to_footer (
    'jQuery().ready(function() {' . "\r\n" .
    'var pulldown_size = jQuery(".td-category-pulldown-filter:first").width();' . "\r\n" .
    'if (pulldown_size > 113) { jQuery(".td-category-pulldown-filter .td-pulldown-filter-list").css({"min-width": pulldown_size, "border-top": "1px solid #444"}); }' . "\r\n" .
    '});'
);
//echo 'category-template';exit;
//print_r($current_category_obj);exit;
?>



<?php td_api_category_template::_helper_show_category_template() ?>
<?php td_api_category_top_posts_style::_helper_show_category_top_posts_style() ?>

<?php show_fibabc_mobile_patros() ?>

<div class="td-main-content-wrap td-container-wrap">
    <div class="td-container">

        <!-- content -->
        <div class="td-pb-row">
            <?php
                switch ($loop_sidebar_position) {

                    default: //default: sidebar right
                        ?>
                            <div class="td-pb-span8 td-main-content">
                                <div class="td-ss-main-content">
                                <?php
                                    if ( get_query_var('paged') ) {
                                        $paged = get_query_var('paged');
                                    } elseif ( get_query_var('page') ) {
                                        $paged = get_query_var('page');
                                    } else {
                                        $paged = 1;
                                    }

                                    //$current_cat_name = $current_category_obj->name;
                                    $current_cat_slug = $current_category_obj->slug;

                                    $args = array(
                                        'posts_per_page' => 2,
                                        'post_type' => array('cortometrajes', 'icortos', '-60seg'),
                                        'paged' => $paged,
                                        //'cat' => $current_category_id,

                                        'meta_query'=> array(
                                            array(
                                                'key' => 'categoria',
                                                'compare' => '=',
                                                'value' => 'documental',
                                                //'type' => 'numeric'
                                            )
                                        ),

                                        'meta_key' => 'categoria'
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
                                            newspaper_custom_cat_pagination($current_cat_slug, $total_pages);
                                        }
                                        ?>

                                        <?php
                                        //td_page_generator::get_pagination();
                                        ?>


                                        <?php wp_reset_postdata(); ?>

                                    <?php else : ?>
                                        <p><?php esc_html_e( 'Sorry, no posts matched your criteria.' ); ?></p>
                                    <?php endif; ?>







                                </div>
                            </div>

                            <div class="td-pb-span4 td-main-sidebar">
                                <div class="td-ss-main-sidebar">
                                    <?php get_sidebar(); ?>
                                </div>
                            </div>
                        <?php
                        break;


                    case 'sidebar_left':
                        ?>
                        <div class="td-pb-span8 td-main-content <?php echo $td_sidebar_position; ?>-content">
                            <div class="td-ss-main-content">
                                <?php locate_template('loop.php', true);?>
                                <?php td_page_generator::get_pagination(); ?>
                            </div>
                        </div>
	                    <div class="td-pb-span4 td-main-sidebar">
		                    <div class="td-ss-main-sidebar">
			                    <?php get_sidebar(); ?>
		                    </div>
	                    </div>
                        <?php

                        break;


                    case 'no_sidebar':
                        ?>
                        <div class="td-pb-span12 td-main-content">
                            <div class="td-ss-main-content">
                                <?php locate_template('loop.php', true);?>
                                <?php td_page_generator::get_pagination(); ?>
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