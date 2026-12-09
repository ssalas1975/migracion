<?php
/*
Plugin Name: ABC ORO
Plugin URI: 
Description: Funcionalidad para la web del ABC Oro
Version: 1.0
Author: Eduardo Rey (at) Neosistec
Author URI: http://neosistec.com
License: 
*/
	
define( 'abc_oro_plugin_version', '1.0' );

function abc_oro_plugin() {
    wp_enqueue_script('abc_oro_js', plugin_dir_url(__FILE__) . 'js/abc-oro.js', array('jquery'));
    wp_register_style('abc_oro_css', plugins_url('css/abc-oro.css',__FILE__ ));
    wp_enqueue_style('abc_oro_css');
} 
add_action( 'init', 'abc_oro_plugin' );

?>