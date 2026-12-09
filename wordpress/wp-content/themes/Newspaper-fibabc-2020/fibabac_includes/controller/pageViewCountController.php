<?php

function remove_pvc_javascript() {
    wp_dequeue_script('a3-pvc-backbone');
    wp_deregister_script('a3-pvc-backbone');
}

add_action('wp_print_scripts', 'remove_pvc_javascript');