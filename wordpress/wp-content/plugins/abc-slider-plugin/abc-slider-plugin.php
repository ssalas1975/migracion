<?php
/*
Plugin Name: ABC ORO Slider Promociones
Plugin URI: 
Description: Funcionalidad para post slider con nombre "promociones" para la web del ABC Oro
Version: 1.0
Author: Eduardo Rey (at) Neosistec
Author URI: http://neosistec.com
License: 
*/
	
define( 'abc_oro_plugin_version', '1.0' );

function abc_slider_plugin() {
    wp_enqueue_script('abc_slider_owl_js', plugin_dir_url(__FILE__) . 'owl.carousel.min.js', array('jquery'));
    wp_enqueue_script('abc_slider_js', plugin_dir_url(__FILE__) . 'abc_slider.js', array('jquery'));
    wp_enqueue_style('abc_slider_owl_css', plugins_url('owl.carousel.css',__FILE__ ));
    wp_enqueue_style('abc_slider_owl_theme_css', plugins_url('owl.theme.css',__FILE__ ));
    wp_enqueue_style('abc_slider_custom', plugins_url('abc_slider.css',__FILE__ ));
} 
add_action( 'init', 'abc_slider_plugin' );

?>