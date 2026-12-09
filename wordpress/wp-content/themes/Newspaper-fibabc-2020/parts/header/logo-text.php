<?php


//read the logo + retina logo
$td_customLogo = td_util::get_option('tds_logo_upload');
$td_customLogoR = td_util::get_option('tds_logo_upload_r');

$td_logo_text = td_util::get_option('tds_logo_text');
$td_tagline_text = stripslashes(td_util::get_option('tds_tagline_text'));

$td_logo_alt = td_util::get_option('tds_logo_alt');
$td_logo_title = td_util::get_option('tds_logo_title');

if (!empty($td_logo_title)) {
    $td_logo_title = ' title="' . $td_logo_title . '"';
}

// H1 on logo when there's no title with H1 in page
// So, H1 is on logo when:
// 1. For index.php template because the content should not have any H1
// 2. For 'page-pagebuilder-latest.php' template, because the the content does not output any page title
// 3. For any tdc or vc content, and not the 'page-pagebuilder-title.php' is used
$td_use_h1_logo = false;
if (is_home()) {
    $td_use_h1_logo = true;
} else if (is_page()) {

    global $post;
    $_wp_page_template = get_post_meta($post->ID, '_wp_page_template', true );

    if ('page-pagebuilder-title.php' === $_wp_page_template) {
        $td_use_h1_logo = false;
    } else if ('page-pagebuilder-latest.php' === $_wp_page_template) {
        $td_use_h1_logo = true;
    } else if ( td_util::is_pagebuilder_content($post)) {
        $td_use_h1_logo = true;
    }
}


if (!empty($td_customLogoR)) {
    if($td_use_h1_logo === true) {
        //echo '<h1 class="td-logo">';
    };

    // retina logo width of the normal logo
    //$retina_logo_id = attachment_url_to_postid($td_customLogo);

//    $retina_logo_width = '';
//	if ($retina_logo_id !== 0) {
//	    $img_props = wp_get_attachment_image_src($retina_logo_id, 'full');
//	    if ($img_props !== false && !empty($img_props[1])) {
//            $retina_logo_width = 'width="' . $img_props[1] . '"';
//        }
//    }

    $showEnv = get_option( 'show_environment', '');
    if($showEnv == 'PRO'){
        $strPathImagesPatros = '/wp-content/uploads/sites/14/2019/09/';
//        $strPathImagesPatrosOei = '/wp-content/uploads/sites/14/2020/10/';
        $strPathImagesPatrosOei = '/wp-content/uploads/sites/23/2020/12/';


    }else{
        $strPathImagesPatros = '/wp-content/uploads/sites/8/2019/09/';
//        $strPathImagesPatrosOei = '/wp-content/uploads/sites/8/2020/10/';
        $strPathImagesPatrosOei = '/wp-content/uploads/sites/19/2020/12/';
    }
    ?>
    <div class="patroscell-header">
        <a class="td-main-logo" href="<?php echo esc_url(home_url( '/' )); ?>">
            <img class="td-retina-data newlogofibabc"  data-retina="<?php echo esc_attr($td_customLogoR) ?>" src="<?php echo $td_customLogo?>" alt="<?php echo $td_logo_alt ?>"<?php echo $td_logo_title ?> <?php echo $retina_logo_width ?>/>
            <span class="td-visual-hidden"><?php bloginfo('name'); ?></span>
        </a>
    </div>

    <div class="patroscell2-header">
        <a href="http://www.institutodelcinecanarias.es/" alt="" target="_blank">
            <img class="logospatros" src="<?php echo $strPathImagesPatros; ?>cinecanarias.jpg" alt="" >
        </a>
    </div>

    <div class="patroscell3-header">
        <a href="https://www.institutodelcine.es/" alt="" target="_blank">
            <img class="logospatros" src="<?php echo $strPathImagesPatros; ?>cinemadrid.jpg" alt="">
        </a>
    </div>

    <div class="patroscell1-header">
        <a href="http://www.oei.es/" alt="" target="_blank">
            <img class="logospatros" src="<?php echo $strPathImagesPatrosOei; ?>oei.jpg" alt="" >
        </a>
    </div>

    <?php
    /*
     <div class="patroscell4-header">
        <a href="https://www.kinemaster.com/" alt="" target="_blank">
            <img class="logospatros2" src="<?php echo $strPathImagesPatros; ?>kinemaster.png" alt="">
        </a>
    </div>
     */
    ?>

    <?php
    if($td_use_h1_logo === true) {
        //echo '</h1>';
    };
} else {
    if (!empty($td_customLogo)) {
        if($td_use_h1_logo === true) {
            echo '<h1 class="td-logo">';
        };
        ?>
        <a class="td-main-logo" href="<?php echo esc_url(home_url( '/' )); ?>">
            <img src="<?php echo $td_customLogo?>" alt="<?php echo $td_logo_alt ?>"<?php echo $td_logo_title ?>/>
            <span class="td-visual-hidden"><?php bloginfo('name'); ?></span>
        </a>
        <?php
        if($td_use_h1_logo === true) {
            echo '</h1>';
        };
    } else { ?>
        <div class="td-logo-text-wrap">
			<span class="td-logo-text-container">
				<a class="td-logo-wrap" href="<?php echo esc_url(home_url( '/' )); ?>">
					<?php
                    if($td_use_h1_logo === true) {
                        echo '<h1 class="td-logo">';
                    };
                    ?>
						<span class="td-logo-text"><?php if(!$td_logo_text) { echo "NEWSPAPER"; } else { echo $td_logo_text; } ?></span>
					<?php
                    if($td_use_h1_logo === true) {
                        echo '</h1>';
                    };
                    ?>
					<span class="td-tagline-text"><?php if(!$td_tagline_text) { echo "DISCOVER THE ART OF PUBLISHING"; } else { echo $td_tagline_text; } ?></span>
				</a>
			</span>
        </div>
        <?php
    }
}
?>