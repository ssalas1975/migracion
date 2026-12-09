<!DOCTYPE html>
<html lang="es">
  <head>

    <?php guiarestaurantes_get_template_part("common/metas", "");   ?>
    <?php
    if (($_ENV["ENVIRON"] == "DES") || ($_ENV["ENVIRON"] == "PRE")) {
        echo '<link rel="stylesheet" type="text/css" href="https://pre-static2.abc.es/assets/latest/css/estilos-guia-restaurantes.css">';
    } else {
        echo '<link rel="stylesheet" type="text/css" href="https://static1.abc.es/assets2/latest/css/estilos-guia-restaurantes.css">';
    }
    ?>
    
   
    <!--Voonto-->
    <script src="//static.vocstatic.com/voonto2/latest/voonto.js" data-cmp="true" data-gdpr-migrate="cookie_20170731"></script>
    
   <?php
   echo  apply_filters('guiarestaurantes_analytic_tagging', VocentoHeaderAPI::LOAD_VOCENTO_SCRIPTS(guiarestaurantes_get_device(), false));
   ?>

  <?php
  guiarestaurantes_get_template_part("common/microformato", "");
  if (is_single()) {
      guiarestaurantes_get_template_part("common/microformato", "single");
  }
  ?>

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
      
  </head>
  <body name="top" data-seccion="portada" data-subseccion="" class="premium">
        
     
      <?php

      if (guiarestaurantes_get_device()=="desktop") {?>
        <span class="mega-superior"><span class="creatividad" data-voc-vam data-voc-vam-position="megabanner"></span></span>
        <span class="oreja izquierda fija"><span class="creatividad" data-voc-vam data-voc-vam-position="skyscraper_izq"></span></span>
        <span class="oreja derecha fija"><span class="creatividad" data-voc-vam data-voc-vam-position="skyscraper_der"></span></span>
    <?php
      }
      if (guiarestaurantes_get_device()=="mobile") {?>
        <aside class="publi-sticky sticky" style="display: none;" >
            <span class="botones cerrar" data-voc-vtm-id="cerrarsticky">
            <span class="icono">
            <svg viewBox="0 0 24 24"><path d="M19,6.41L17.59,5L12,10.59L6.41,5L5,6.41L10.59,12L5,17.59L6.41,19L12,13.41L17.59,19L19,17.59L13.41,12L19,6.41Z"></path></svg>
            </span>
            </span>
            <span class="creatividad" data-voc-vam data-voc-vam-position="megabanner"></span>
        </aside>
    <?php
      }


      echo VocentoHeaderAPI::LOAD_CUSTOM_BLOCK(guiarestaurantes_get_device(), false, 'trackingBody');

      echo apply_filters('guiarestaurantes_pre_render_header', VocentoHeaderAPI::LOAD_HEADER(guiarestaurantes_get_device(), false));
      
      guiarestaurantes_get_template_part("common/menu", "");

      guiarestaurantes_get_template_part("common/searcher", "");



    ?>

    <span class="creatividad" data-voc-vam="" data-voc-vam-position="cintillo"></span>



