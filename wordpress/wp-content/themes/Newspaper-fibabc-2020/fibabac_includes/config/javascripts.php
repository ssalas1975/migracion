<?php

function load_custom_scripts()
{
    // load config file
    $configFile = 'config.' . (isset($_ENV["ENVIRON"]) ? strtolower($_ENV["ENVIRON"]) : 'pro') . '.php';
    include $configFile;
    if (!isset($config)) {
        throw new Exception('can not load config file: ' . $configFile);
    }

    /*$cacheKeyVersion = time();

    wp_register_script('vendors-head', $config['path']['vendors-head'], array(), null, false);
    wp_register_script('voonto', $config['path']['voonto'], array(), null, true);
    wp_register_script('fibabc-init', $config['path']['fibabc-init'], array(), $cacheKeyVersion, true);
    wp_register_script('video-player', $config['path']['video-player'], array(), null, true);
    wp_register_script('jquery-inview', $config['path']['jquery-inview'], array(), null, true);
    wp_register_script('jquery-lazyload', $config['path']['jquery-lazyload'], array(), null, true);

    wp_enqueue_script('vendors-head');
    wp_enqueue_script('voonto');
    wp_enqueue_script('fibabc-init');
    wp_enqueue_script('video-player');
    wp_enqueue_script('jquery-inview');
    wp_enqueue_script('jquery-lazyload');*/

    add_action('wp_footer', 'getJsFooter');
}

function getJsFooter () {
    echo VocentoHeaderAPI::LOAD_CUSTOM_BLOCK('desktop',false,'jsFooter');
}
/*
function load_custom_scripts()
{
    // load config file
    $configFile = 'config.' . (isset($_ENV["ENVIRON"]) ? strtolower($_ENV["ENVIRON"]) : 'pro') . '.php';
    include $configFile;
    if (!isset($config)) {
        throw new Exception('can not load config file: ' . $configFile);
    }

    $cacheKeyVersion = time();

    wp_register_script('logger', $config['path']['logger'], array(), null, true);
    wp_register_script('fibabc-init', $config['path']['fibabc-init'], array(), $cacheKeyVersion, true);
    wp_register_script('video-player', $config['path']['video-player'], array(), null, true);
    wp_register_script('jquery-inview', $config['path']['jquery-inview'], array(), null, true);
    wp_register_script('jquery-lazyload', $config['path']['jquery-lazyload'], array(), null, true);
    wp_register_script('vocuser', $config['path']['voc-user'], array(), null, true);
    wp_register_script('comments', $config['path']['comments'], array(), null, true);

    wp_enqueue_script('logger');
    wp_enqueue_script('fibabc-init');
    wp_enqueue_script('video-player');
    wp_enqueue_script('jquery-inview');
    wp_enqueue_script('jquery-lazyload');
    wp_enqueue_script('vocuser');
    wp_enqueue_script('comments');
}
*/
add_filter('wp_enqueue_scripts', 'load_custom_scripts', 0);