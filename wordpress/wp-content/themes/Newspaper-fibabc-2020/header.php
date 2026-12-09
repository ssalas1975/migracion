<!doctype html >
<!--[if IE 8]>    <html class="ie8" lang="en"> <![endif]-->
<!--[if IE 9]>    <html class="ie9" lang="en"> <![endif]-->
<!--[if gt IE 8]><!--> <html <?php language_attributes(); ?>> <!--<![endif]-->
<head>
    <?php
    if (\extension_loaded('newrelic')) { // Ensure PHP agent is available
        newrelic_disable_autorum();
      }
    ?>
    <?php
    $titlePage = get_post_meta(get_the_ID(), '_aioseop_title', true);
    $descriptionPage = get_post_meta(get_the_ID(), '_aioseop_description', true)
    ?>
    <title><?php echo $titlePage; ?></title>
    <meta name="description" content="<?php echo $descriptionPage; ?>">
    <meta charset="<?php bloginfo( 'charset' );?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="pingback" href="<?php bloginfo( 'pingback_url' ); ?>" />
    <?php
    $currentDate = new DateTime();
    $currentDateTimeStamp = $currentDate->getTimestamp();
    //echo '<!-- get_the_ID:' . get_the_ID() . '-->';
    ?>
    <!-- Custom metas newspaper FIBABC -->
    <meta property="fb:pages" content="7377874895"></meta>
    <meta property="og:type" content="article" />
    <meta property="og:url" content="<?php echo home_url( $wp->request ); ?>" />
    <meta property="og:title" content="<?php wp_title('-', true, 'right'); ?>" />
    <meta property="og:description" content="<?php bloginfo( 'description' ); ?>"></meta>
    <meta property="og:updated_time" content="<?php echo $currentDateTimeStamp; ?>"></meta>

    <meta name="twitter:url" content="<?php echo home_url( $wp->request ); ?>"></meta>
    <meta name="twitter:site" content="@fibabc_es"></meta>
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:description" content="<?php bloginfo( 'description' ); ?>"></meta>
    <?php
    if(is_single()){
        ?>
        <meta name="twitter:image" content="<?php echo get_site_url() . get_the_post_thumbnail_url(get_the_ID(),'full'); ?>"></meta>
        <?php
    }else{
        $imgUrlOgImage = getImageByAttachmentId(1668); //logo_FIBABC_gral.png
        ?>
        <meta property="og:image" content="<?php echo get_site_url() . $imgUrlOgImage; ?>"></meta>
        <meta name="twitter:image" content="<?php echo get_site_url() . $imgUrlOgImage; ?>"></meta>
        <?php
    }
    $wpcf7ApiSettings = get_option('contact_form_api_settings', '');
    ?>
    <script type='text/javascript'>
        /* <![CDATA[ */
        <?php
            echo 'var wpcf7 = {"apiSettings":{"root":"'. $wpcf7ApiSettings .'/wp-json/contact-form-7/v1","namespace":"contact-form-7/v1"}};';
        ?>
        /* ]]> */
    </script>
    <!-- Custom metas newspaper FIBABC -->
    <?php
    wp_head(); /** we hook up in wp_booster @see td_wp_booster_functions::hook_wp_head */
    ?>
</head>

<body <?php body_class() ?> itemscope="itemscope" itemtype="<?php echo td_global::$http_or_https?>://schema.org/WebPage">

<?php
$imgUrlLoadingSpinnerDestacados = getImageByAttachmentId(1546); //loading-spinner.gif
$imgUrlLoadingSpinnerFilaCinco = getImageByAttachmentId(1546); //loading-spinner.gif
?>
<input type="hidden" id="hidden-imgLoadingDestacados" value="<?php echo $imgUrlLoadingSpinnerDestacados; ?>" />
<input type="hidden" id="hidden-imgLoadingFilaCinco" value="<?php echo $imgUrlLoadingSpinnerFilaCinco; ?>" />


<?php /* scroll to top */?>
<div class="td-scroll-up"><i class="td-icon-menu-up"></i></div>

<?php locate_template('parts/menu-mobile.php', true);?>
<?php locate_template('parts/search.php', true);?>


<div id="td-outer-wrap" class="td-theme-wrap">
    <?php //this is closing in the footer.php file ?>

<?php
/*
 * loads the header template set in Theme Panel -> Header area
 * the template files are located in ../parts/header
 */
td_api_header_style::_helper_show_header();

do_action('td_wp_booster_after_header'); //used by unique articles