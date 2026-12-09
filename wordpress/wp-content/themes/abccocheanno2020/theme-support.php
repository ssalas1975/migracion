<?php
/**
 * Theme support for Abccocheanno2020
 */
add_action('after_setup_theme', function() {
    if (file_exists(get_stylesheet_directory() . '/helpers/AMPHelper.php')) {
        require_once get_stylesheet_directory() . '/helpers/AMPHelper.php';
    }
});