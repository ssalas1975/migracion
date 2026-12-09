<?php
$url = str_replace("fibabc2020.abc.es", "fibabc.abc.es", get_stylesheet_directory_uri());
$config = array(
    'paths' => array(
        // generic vendors
        // 'loggerPath' => get_stylesheet_directory_uri() . '/js/logger.min.js',
        // 'jquery-inview' => get_stylesheet_directory_uri() . '/js/jquery.inview.min.js',
        'loggerPath' => $url . '/js/logger.min.js',
        'jquery-inview' => $url . '/js/jquery.inview.min.js',

        // voonto vendors
        'vendors-head' => '//static.vocstatic.com/voonto/latest/vendors-head.js',
        'voonto' => '//static.vocstatic.com/voonto/latest/voonto.js',

        // video
        'video-player' => '//static.vocstatic.com/video-player/latest/video-player.js',

        // gigya & comments
        'vocUserPath' => '//des-cabeceras.abc.es/vocuser/v4/resources/js/abc/loader/vocento-vocuser-preloader.js',
        'commentsPath' => '//des-static.vocstatic.com/comments/latest/comments.js',
        'templatesUrl' => '//des-static.vocstatic.com/comments/latest/templates',

        // fibabc
        // 'fibabc-init' => get_stylesheet_directory_uri() . '/js/fibabc-init.js',
        'fibabc-init' => $url . '/js/fibabc-init.js',
        
        'page-view-endpoint' => rest_url('/pvc/v1'),

        // 'fibabc-votaciones' => get_stylesheet_directory_uri() . '/js/votaciones.js',
        // 'fibabc-filtros-busqueda' => get_stylesheet_directory_uri() . '/js/filtros-busqueda-widget.js',
        // 'fibabc-filtros-finalistas' => get_stylesheet_directory_uri() . '/js/filtros-finalistas.js',
        // 'fibabc-filtros-widget-destacados' => get_stylesheet_directory_uri() . '/js/filtros-widget-destacados-vocento.js',
        // 'fibabc-paginate-widget-fila-cinco' => get_stylesheet_directory_uri() . '/js/paginate-widget-fila-5-vocento.js',
        // 'fibabc-analitica' => get_stylesheet_directory_uri() . '/js/config-analitica.js',
        // 'fibabc-customer-service' => get_stylesheet_directory_uri() . '/js/send-customer-service-inscripcion.js'
        'fibabc-votaciones' => $url . '/js/votaciones.js',
        'fibabc-filtros-busqueda' => $url . '/js/filtros-busqueda-widget.js',
        'fibabc-filtros-finalistas' => $url . '/js/filtros-finalistas.js',
        'fibabc-filtros-widget-destacados' => $url . '/js/filtros-widget-destacados-vocento.js',
        'fibabc-paginate-widget-fila-cinco' => $url . '/js/paginate-widget-fila-5-vocento.js',
        'fibabc-analitica' => $url . '/js/config-analitica.js',
        'fibabc-customer-service' => $url . '/js/send-customer-service-inscripcion.js'



        //'fibabc-combobox' => get_stylesheet_directory_uri() . '/js/combobox.js',
        //'fibabc-jquery-ui' => get_stylesheet_directory_uri() . '/js/jquery-ui-combobox.js'

    )
);
