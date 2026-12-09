<!DOCTYPE html>
<html amp lang="es">
  <head>
    <?php
    if (\extension_loaded('newrelic')) { // Ensure PHP agent is available
        newrelic_disable_autorum();
    }
    $meta_values=guiarestaurantes_get_meta_head(); ?>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no" />
    <title><?php echo $meta_values['title'] ?></title>
    <meta name="keywords" content="<?php echo $meta_values['keywords']?>">
    <meta name="description" content="<?php echo $meta_values['description']?>">
    <link rel="canonical" href="<?php echo $meta_values['url']?>">
    <meta property="og:title" content="<?php echo $meta_values['title']?>">
    <meta property="og:type" content="">
    <meta property="og:url" content="<?php echo $meta_values['url']?>">
    <meta property="og:description" content="<?php echo $meta_values['description']?>">
    <meta property="og:site_name" content="ABC">
    <meta property="og:locale" content="es_ES">
    <meta property="og:image" content="<?php echo $meta_values['image']?>">
    <meta property="og:article:tag" content="">
    <meta property="og:article:published_time" content="<?php echo $meta_values['publish_date']?>">
    <meta property="og:article:modified_time" content="<?php echo $meta_values['modified_date']?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:site" content="@abc_es">
    <meta name="twitter:url" content="<?php echo $meta_values['url']?>">
    <meta name="twitter:title" content="<?php echo $meta_values['title']?>">
    <meta name="twitter:description" content="<?php echo $meta_values['description']?>">
    <meta name="twitter:image" content="<?php echo $meta_values['image']?>">
    <link rel="image_src" type="image/jpeg" href="<?php echo $meta_values['image']?>">
    <meta name="news_keywords" content="">
    <meta name="date" content="<?php echo $meta_values['publish_date']?>">
    <meta name="DC.date.Issued" content="<?php echo $meta_values['date']?>">
    <meta property="article:published_time" content="<?php echo $meta_values['publish_date']?>">
    <meta property="article:modified_time" content="<?php echo $meta_values['modified_date']?>">
    <meta name="amp-google-client-id-api" content="googleanalytics">
     <link rel="shortcut icon" href="/comun/2018/img/iconos-metas/favicon-2016.ico" type="image/x-icon" />
      <link rel="icon" href="/comun/2018/img/iconos-metas/favicon-2016.ico"/>
      <link rel="apple-touch-icon" href="/comun/2018/img/iconos-metas/upper-touch-icon.png"/>
      <link rel="apple-touch-icon" href="/comun/2018/img/iconos-metas/apple-touch-icon-60x60.png" sizes="60x60">
      <link rel="apple-touch-icon" href="/comun/2018/img/iconos-metas/apple-touch-icon-57x57.png" sizes="57x57">
      <link rel="apple-touch-icon" href="/comun/2018/img/iconos-metas/apple-touch-icon-72x72.png" sizes="72x72">
      <link rel="apple-touch-icon" href="/comun/2018/img/iconos-metas/apple-touch-icon-76x76.png" sizes="76x76">
      <link rel="apple-touch-icon" href="/comun/2018/img/iconos-metas/apple-touch-icon-114x114.png" sizes="114x114">
      <link rel="apple-touch-icon" href="/comun/2018/img/iconos-metas/apple-touch-icon-120x120.png" sizes="120x120">
      <link rel="apple-touch-icon" href="/comun/2018/img/iconos-metas/apple-touch-icon-144x144.png" sizes="144x144">
      <link rel="apple-touch-icon" href="/comun/2018/img/iconos-metas/apple-touch-icon-152x152.png" sizes="152x152">
      <link rel="apple-touch-icon" href="/comun/2018/img/iconos-metas/apple-touch-icon-180x180.png" sizes="180x180">
      <link rel="icon" type="image/png" href="/comun/2018/img/iconos-metas/favicon-16x16.png" sizes="16x16">
      <link rel="icon" type="image/png" href="/comun/2018/img/iconos-metas/favicon-32x32.png" sizes="32x32">
      <link rel="icon" type="image/png" href="/comun/2018/img/iconos-metas/favicon-96x96.png" sizes="96x96">
      <link rel="icon" type="image/png" href="/comun/2018/img/iconos-metas/favicon-192x192.png" sizes="192x192">
      <meta name="msapplication-square70x70logo" content="/comun/2018/img/iconos-metas/smalltile.png"/>
      <meta name="msapplication-wide310x150logo" content="/comun/2018/img/iconos-metas/widetile.png"/>
      <meta name="msapplication-square150x150logo" content="/comun/2018/img/iconos-metas/mediumtile.png"/>
      <meta name="msapplication-square310x310logo" content="/comun/2018/img/iconos-metas/largetile.png"/>
    <script async src="https://cdn.ampproject.org/v0.js"></script>
    <script async custom-element="amp-sidebar" src="https://cdn.ampproject.org/v0/amp-sidebar-0.1.js"></script>
    <script async custom-element="amp-ad" src="https://cdn.ampproject.org/v0/amp-ad-0.1.js"></script>
    <script async custom-element="amp-form" src="https://cdn.ampproject.org/v0/amp-form-0.1.js"></script>
    <script async custom-element="amp-carousel" src="https://cdn.ampproject.org/v0/amp-carousel-0.1.js"></script>
    <script async custom-element="amp-iframe" src="https://cdn.ampproject.org/v0/amp-iframe-0.1.js"></script>
    <script async custom-element="amp-analytics" src="https://cdn.ampproject.org/v0/amp-analytics-0.1.js"></script>
    <script async custom-element="amp-accordion" src="https://cdn.ampproject.org/v0/amp-accordion-0.1.js"></script>
    <script async custom-element="amp-social-share" src="https://cdn.ampproject.org/v0/amp-social-share-0.1.js"></script>
    <script async custom-element="amp-brightcove" src="https://cdn.ampproject.org/v0/amp-brightcove-0.1.js"></script>
    <script async custom-element="amp-selector" src="https://cdn.ampproject.org/v0/amp-selector-0.1.js"></script>
    <script async custom-element="amp-youtube" src="https://cdn.ampproject.org/v0/amp-youtube-0.1.js"></script>
    <script async custom-element="amp-twitter" src="https://cdn.ampproject.org/v0/amp-twitter-0.1.js"></script>
    <script async custom-element="amp-consent" src="https://cdn.ampproject.org/v0/amp-consent-0.1.js"></script>
  
    <script async custom-element="amp-access" src="https://cdn.ampproject.org/v0/amp-access-0.1.js"></script>
    <script async custom-template="amp-mustache" src="https://cdn.ampproject.org/v0/amp-mustache-0.2.js"></script>
    <?php
    global $post;
    apply_filters('paywall_script_amp', $post);
    ?>

    <style amp-boilerplate>
      body{-webkit-animation:-amp-start 8s steps(1,end) 0s 1 normal both;-moz-animation:-amp-start 8s steps(1,end) 0s 1 normal both;-ms-animation:-amp-start 8s steps(1,end) 0s 1 normal both;animation:-amp-start 8s steps(1,end) 0s 1 normal both}
      @-webkit-keyframes -amp-start{from{visibility:hidden}to{visibility:visible}}
      @-moz-keyframes -amp-start{from{visibility:hidden}to{visibility:visible}}
      @-ms-keyframes -amp-start{from{visibility:hidden}to{visibility:visible}}
      @-o-keyframes -amp-start{from{visibility:hidden}to{visibility:visible}}
      @keyframes -amp-start{from{visibility:hidden}to{visibility:visible}}
    </style>
    <noscript>
      <style amp-boilerplate>body{-webkit-animation:none;-moz-animation:none;-ms-animation:none;animation:none}</style>
    </noscript>
      <?php
      if (($_ENV["ENVIRON"] == "DES") || ($_ENV["ENVIRON"] == "PRE")) {
          ?>
          <style amp-custom><?php echo file_get_contents('https://pre-static1.abc.es/assets/latest/css/amp/estilos-guia-restaurantes-amp.css'); ?></style>
      <?php
      } else {
          ?>
          <style amp-custom><?php echo file_get_contents('https://static1.abc.es/assets2/latest/css/amp/estilos-guia-restaurantes-amp.css'); ?></style>
      <?php
      }
    ?>
       <?php
       guiarestaurantes_get_template_part("common/microformato", "");
       if (is_single()) {
           guiarestaurantes_get_template_part("common/microformato", "singleamp");
       }
       ?>
  </head>
   <body class="premium">
       <?php
       echo apply_filters('guiarestaurantes_pre_render_header', VocentoHeaderAPI::LOAD_HEADER(guiarestaurantes_get_device(), false));
       ?>

       <?php guiarestaurantes_get_template_part("common/menu", ""); ?>
        <?php guiarestaurantes_get_template_part("common/searcher", ""); ?>

