<!doctype html >
<!--[if IE 8]>    <html class="ie8" lang="en"> <![endif]-->
<!--[if IE 9]>    <html class="ie9" lang="en"> <![endif]-->
<!--[if gt IE 8]><!--> <html <?php language_attributes(); ?>> <!--<![endif]-->
<head>
    <title><?php wp_title('|', true, 'right'); ?></title>
    <meta charset="<?php bloginfo( 'charset' );?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="pingback" href="<?php bloginfo( 'pingback_url' ); ?>" />
    <?php
    wp_head(); /** we hook up in wp_booster @see td_wp_booster_functions::hook_wp_head */
    ?>
    <!-- ADOBE ANALYTICS -->
    <script src="//static.vocstatic.com/voonto2/latest/voonto.js " data-cmp="true" data-gdpr-migrate="viewed_cookie_policy"></script>
    <script src="//static.vocstatic.com/tag-manager/latest/vtm.js" data-property-id="7d7c0790761bf4e65ff128b37ff7d599996ca047" data-analytics-id="ppll_pro" data-legacy-adbd="true" data-legacy-krux="qwote8h50" data-legacy-comscore="7715761"></script>
    <script>TagManager.ready.then(function() {TagManager.set({}).track();});</script>
    <!-- FIN ADOBE ANALYTICS -->

    <!-- Código GTM -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-5K3Z88');</script>
    <!-- Código GTM -->
</head>

<body <?php body_class() ?> itemscope="itemscope" itemtype="<?php echo td_global::$http_or_https?>://schema.org/WebPage">
      
<!-- Código GTM -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-5K3Z88" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>

<!-- Código COMSCORE -->
<noscript><img src="//sb.scorecardresearch.com/p?c1=2&amp;c2=7715761&amp" height="1" width="1" alt="*" /></noscript>

<!-- Código ADOBE -->
<noscript><img src="//vocento.d3.sc.omtrdc.net/b/ss/vocelcomercio,voces/1/G.4--S/1212121?pageName=&g=/without-js" width="1" height="1" border="0" /></noscript>      
      
    

<?php /* scroll to top */?>
<div class="td-scroll-up"><i class="td-icon-menu-up"></i></div>

<?php locate_template('parts/menu-mobile.php', true);?>
<?php locate_template('parts/search.php', true);?>
  
 
<div id="td-outer-wrap" class="td-theme-wrap<?php if (td_util::get_option('tds_search_placement') == 'top_bar') { echo ' td-search-top-bar'; } ?>">
    <?php //this is closing in the footer.php file ?>

<?php
/*
 * loads the header template set in Theme Panel -> Header area
 * the template files are located in ../parts/header
 */
td_api_header_style::_helper_show_header();

do_action('td_wp_booster_after_header'); //used by unique articles

