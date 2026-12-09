<?php
/**
 * Theme support for Abccocheanno2025
 */
add_action('after_setup_theme', function() {
    // Include helpers early so constants are defined
    if (file_exists(get_stylesheet_directory() . '/helpers/AMPHelper.php')) {
        require_once get_stylesheet_directory() . '/helpers/AMPHelper.php';
    }
});