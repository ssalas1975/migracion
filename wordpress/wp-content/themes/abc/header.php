<!DOCTYPE html>
<html <?php language_attributes(); ?> class="no-js">
<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<link rel="profile" href="http://gmpg.org/xfn/11">
	<link rel="pingback" href="<?php bloginfo('pingback_url'); ?>">
	<link rel="shortcut icon" href="<?php echo get_template_directory_uri(); ?>/favicon.ico" type="image/x-icon">
    <link rel="icon" href="<?php echo get_template_directory_uri(); ?>/favicon.ico" type="image/x-icon">
	<title><?php the_title(); ?></title>
	<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/style.css">
<script src="//static.vocstatic.com/voonto2/latest/voonto.js" data-cmp="true" data-cmp-position="bottom"></script>
<!-- <script src="//static.vocstatic.com/voonto2/latest/migrate.js"></script>
<script src="//static.vocstatic.com/tag-manager/latest/vtm.js"></script> -->

<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/carousel.css?v=1.0.1" media="screen">

	<?php wp_head(); ?>
	<meta name="viewport" content="width=device-width, user-scalable=no" />
	<meta name="MobileOptimized" content="width" />
	<meta name="apple-mobile-web-app-capable" content="yes" />

<?php
            // switch_to_blog(get_current_blog_id());
            // $nameofblog = get_bloginfo( 'name' );
            // $nameofblog = str_replace(" ","-",iconv('UTF-8','ASCII//TRANSLIT',$nameofblog));

            // $author_id = $post->post_author;
            // $value_voc_au = get_the_author_meta( 'user_nicename' , $author_id );

            // $value_voc_s1 = $nameofblog;
            // $value_voc_s2 = "";
            // $value_voc_s3 = "";
            // $value_voc_s4 = "";
            // $value_voc_tn = "portadilla";
            // $value_voc_tc = "portadilla";
            // $value_voc_tcnew = "portadilla";
            // $value_voc_fep = "";
            // $value_voc_fem = "";
            // $value_voc_top = "";


            // if( is_front_page() ){
            // $value_voc_s1 = "";
            // }

            // if( is_category() ){
            // 	$value_voc_s2 = "categorias";
            // 	$category = get_the_category();
            // 	$value_voc_s3 = $category[0]->cat_name;
            // }

            // if( is_author() ){
            // $value_voc_s2 = "autor";
            // $value_voc_s3 = get_the_author_meta('user_nicename');
            // }

            // if( is_date() ){
            // 	$value_voc_s2 = "archivo";
            // 	$value_voc_s3 = get_the_time('Y').'/'.get_the_time('m');
            // }

            // if( is_singular('post') )
            // {
            // 	$value_voc_tn = $post->post_name;
            // 	$value_voc_tc = "noticia";
            // 	$value_voc_tcnew = "noticia.post";
            // 	$value_voc_fep = gmdate("Ymdshm", get_post_time( ));
            // 	$value_voc_fem = gmdate("Ymdshm", get_post_time( ));

            // 	global $post;
            // 	$tags = wp_get_post_tags($post->ID);
            // 	$tagCount = 0;
            // 	$max = count($tags);
            // 	foreach( $tags as $tag )
            // 	{
            // 		$value_voc_top .= $tag->slug;
            // 		if( $tagCount >= 0 && $tagCount < ($max-1) )
            // 		{
            // 			$value_voc_top.= ",";
            // 		}
            // 		$tagCount ++;
            // 	}
            // }

            // $valueUrl = "http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
            // if (strpos($valueUrl, 'temas') !== false) {
            // 	$value_voc_s1 = "temas";
            // 	$value_voc_s2 = cets_get_topic_name($topicid);
            // }

            // if ( is_tag() ) {
            // 	$value_voc_s2 = "etiquetas";
            // 	$value_voc_s3 = single_tag_title();
            // }


            ?>
			<!--script>
			var vot_ate = 'opinion';
			var voc_se = 'blogs';

			var voc_s1 = '<?php //echo $value_voc_s1;?>';
			var voc_s2 = '<?php //echo $value_voc_s2;?>';
			var voc_s3 = '<?php //echo $value_voc_s3;?>';
			var voc_s4 = '<?php //echo $value_voc_s4;?>';
			var voc_tn = '<?php //echo $value_voc_tn;?>';
			var voc_ho = '';
			var voc_tc = '<?php //echo $value_voc_tc;?>';
			var voc_tcnew = '<?php //echo $value_voc_tcnew;?>';

			var cov_ed = '';
			var voc_au = '<?php //echo $value_voc_au;?>';
			var voc_fep = '<?php //echo $value_voc_fep;?>';
			var voc_fem = '<?php //echo $value_voc_fem;?>';
			var voc_or = 'RL';
			var voc_pr = '1';
			var voc_pl = '';
			var voc_pu = 'wordpress';
			var voc_ate = 'opinion';
			var voc_adp = '';
			var voc_adb = '';
			var voc_top = '<?php //echo $value_voc_top;?>';
			var voc_idi = '';
			</script-->
			<?php do_action('analytical_header'); ?>
</head>

<body <?php body_class(); ?>>
<?php  //do_action('vocento_analytics_after_body_start');?>
<?php do_action('analytical_body'); ?>

<div id="page">

		<header id="menu">
			<nav id="site-navigation" class="main-navigation">
				<?php
                    wp_nav_menu();

                ?>
			</nav>

			<div id="secondNav">
				<?php
wp_nav_menu(array('theme_location' => 'secondary' )); ?>
			</div>

		</header>
		<!--script>try {TagManager.ready.then(function() {TagManager.set({}).track();});}catch(err) {}</script>
	<noscript><img src="https://vocento.d3.sc.omtrdc.net/b/ss/vocabcesdev,vocesdev/1/G.4--NS/1111111?pageName=&g=" width="1"height="1" border="0" /></noscript-->