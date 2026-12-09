<?php

function load_overrides() {
    require_once __DIR__.'/includes/modules/td_module_fibabc.php';
}

add_action('init', 'load_overrides', -999);

function remove_native_jquery() {
    wp_dequeue_script('jquery');
    wp_deregister_script('jquery');

    wp_dequeue_script('jquery-migrate');
    wp_deregister_script('jquery-migrate');

//    wp_dequeue_script('jquery.themepunch.revolution.js');
//    wp_deregister_script('jquery.themepunch.revolution.js');
//
//    wp_dequeue_script('jquery.themepunch.revolution.min.js');
//    wp_deregister_script('jquery.themepunch.revolution.min.js');

}

add_action('wp_print_scripts', 'remove_native_jquery');

