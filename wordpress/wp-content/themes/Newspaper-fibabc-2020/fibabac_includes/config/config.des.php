<?php

$config = array(
    'path' => array(
        // generic vendors
        'logger' => get_stylesheet_directory_uri() . '/js/logger.min.js',
        'jquery-inview' => get_stylesheet_directory_uri() . '/js/jquery.inview.min.js',
        'jquery-lazyload' => 'http://cdnjs.cloudflare.com/ajax/libs/jquery.lazyload/1.9.1/jquery.lazyload.min.js',

        // voonto vendors
        'vendors-head' => '//static.vocstatic.com/voonto/latest/vendors-head.js',
        'voonto' => '//static.vocstatic.com/voonto/latest/voonto.js',

        // video
        'video-player' => '//static.vocstatic.com/video-player/latest/video-player.js',

        // gigya & comments
        'voc-user' => '//des-cabeceras.abc.es/vocuser/v4/resources/js/abc/loader/vocento-vocuser-preloader.js',
        'comments' => '//des-static.vocstatic.com/comments/latest/comments.js',
        'templates-url' => '//des-static.vocstatic.com/comments/latest/templates',

        // fibabc
        'fibabc-init' => get_stylesheet_directory_uri() . '/js/fibabc-init.js',
        'page-view-endpoint' => rest_url('/pvc/v1'),
        'fibabc-endpoint' => rest_url('fibabc/v1'),

        'fibabc-votaciones' => get_stylesheet_directory_uri() . '/js/votaciones.js',
        'fibabc-filtros-busqueda' => get_stylesheet_directory_uri() . '/js/filtros-busqueda-widget.js',
        'fibabc-filtros-finalistas' => get_stylesheet_directory_uri() . '/js/filtros-finalistas.js',
        'fibabc-filtros-widget-destacados' => get_stylesheet_directory_uri() . '/js/filtros-widget-destacados-vocento.js',
        'fibabc-paginate-widget-fila-cinco' => get_stylesheet_directory_uri() . '/js/paginate-widget-fila-5-vocento.js',
        'fibabc-analitica' => get_stylesheet_directory_uri() . '/js/config-analitica.js',
        'fibabc-customer-service' => get_stylesheet_directory_uri() . '/js/send-customer-service-inscripcion.js'

//        'fibabc-combobox' => get_stylesheet_directory_uri() . '/js/combobox.js',
//        'fibabc-jquery-ui' => get_stylesheet_directory_uri() . '/js/jquery-ui-combobox.js'

    ),
    'brightcove' => array(
        'oauth-endpoint' => 'https://oauth.brightcove.com/v3',
        'analytics-endpoint' => 'https://analytics.api.brightcove.com/v1',
        'account-name' => 'abc',
        'account-id' => '55814260001',
        'client-id' => '12a8619d-149e-4217-a09d-09b90c0cefb4',
        'client-secret' => 'iZJ_7J-wiHFiOIb_vgLcy7rObKgwDdJJQJRO2qBMlYT_1XOMqG0bA6ae3c-YciUD4PhPYLIRFfvo4vyKd0lZrw'
    )
);
