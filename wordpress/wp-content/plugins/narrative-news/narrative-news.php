<?php
/*
Plugin Name: Vocento Narrative News
Plugin URI: https://www.vocento.com
Description:
Version: 1.0.0
Author: Vocento
Author URI: https://www.vocento.com
License: GPLv2 or later
Text Domain: voc-bots
*/

require_once plugin_dir_path( __FILE__ ) . 'includes/posttypes.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/metaboxes.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/taxonomia.php';

add_action( 'parse_request', 'narrative_news_load_request' );
function narrative_news_load_request() {
    require_once plugin_dir_path( __FILE__ ) . 'includes/generateDataFile.php';
}

register_activation_hook( __FILE__, 'create_narrative_news_post_type' );

