<?php

/**
 * Plugin Name: Vocento Salsa de Chiles
 * Description: Concurso Salsa de Chiles
 * Version: 1.0.0
 * Author: Javier Godoy
 * Author URI: https://www.meytel.net
 */

require_once('data/functions.php');
require_once('common/types-register.php');
require_once('api/rest-api.php');
require_once('admin/admin.php');


// If this file is called directly, abort.
if (!defined('WPINC')) {
    die;
}


/**
 * Starts the plugin.
 *
 * @since 1.0.0
 */

 /**Register sizes */
 add_image_size("grid-candidate",614,460, true);
 add_image_size("candidate-single",790,573, true);

 /** Register admin pages */
add_action('plugins_loaded', 'vcsc_admin_setup');
function vcsc_admin_setup()
{
    $main_page = new VCSC_Root_Menu_Page(array(new VCSC_Settings_Menu_Page(), new VCSC_Sync_Menu_Page()));
    $main_page->init();
}

/** Add styles and scripts */
add_action( 'wp_enqueue_scripts', 'vcsc_add_scripts' );
function vcsc_add_scripts() {
    wp_register_script( 'salsa-chiles-lib-js', plugin_dir_url( __FILE__ ) . 'js/dist/index.js', null,'031120221146',true  );
    wp_register_script( 'salsa-chiles-js', plugin_dir_url( __FILE__ ) . 'js/index.js', array('jquery'),'031120221146',true  );
    wp_enqueue_script( 'salsa-chiles-lib-js' );
    wp_enqueue_script( 'salsa-chiles-js' );

    wp_register_script( 'salsa-chiles-js-maps', plugin_dir_url( __FILE__ ) . 'js/map.js', array('jquery'),'',true  );
    wp_enqueue_script( 'salsa-chiles-js-maps' );

    $wp_vars = array( 
        'api_url' => get_option('vcsc_url_api_gce'),
        'wp_url' => get_option('vcsc_domain'),
        'login_url' => get_option('vcsc_url_login')
    );

    wp_localize_script(  'salsa-chiles-js', 'WPSalsaChiles',  $wp_vars);
    wp_localize_script(  'salsa-chiles-lib-js', 'WPSalsaChiles',  $wp_vars);

    wp_enqueue_style('vcsc-front-styles', plugins_url('css/front-styles.css', __FILE__), array(),"031120221146");
}

add_action( 'admin_enqueue_scripts', 'vcsc_admin_add_scripts' );
function vcsc_admin_add_scripts() {
    $wp_vars = array( 
        'apikey' => get_option('vcsc_gmaps_key'),
    );

    wp_register_script( 'salsa-chiles-lib-map-back', plugin_dir_url( __FILE__ ) . 'js/map-back.js', array('jquery'),'',true  );
    wp_enqueue_script( 'salsa-chiles-lib-map-back' );
    wp_localize_script( 'salsa-chiles-lib-map-back', 'WPSalsaChilesBack',  $wp_vars);
}

/**
 * Check if contest is open for voting
 */
function vcsc_contest_is_open(){
    return get_option('vcsc_contest_state') == "voting";
}

/** Hides admin bar (for development purpouses) */
add_action('after_setup_theme', 'vcsc_remove_admin_bar');
function vcsc_remove_admin_bar() {
    show_admin_bar(false);
}


/**Filters smoothscroll for problems with Header API */
add_filter( 'script_loader_src', 'vcsc_filter_scripts' );
function vcsc_filter_scripts( $url )
{
    if( is_admin() ) return $url;
    if(str_contains($url,"smoothscroll")){
        return "";
    }
    return $url;
}

/**
 * ADd rewrite rules for candidates
 */
add_action('init', 'vcsc_candidate_rewrite');
function vcsc_candidate_rewrite() {
    $contests =  get_terms( array(
		'taxonomy' => 'premio',
		'hide_empty' => false,
	) );

    foreach($contests as $contest){
        add_rewrite_rule('^'.$contest->slug.'/(.+)', 'index.php?post_type=candidato&name=$matches[1]', 'top');
    }
}


/** candidate custom slug */
add_filter('post_type_link','vcsc_candidate_rewrite_url', 10, 3);
function vcsc_candidate_rewrite_url( $permalink, $post, $leavename ){
    if ($post->post_type == "candidato") {
        $contest_id = get_post_meta($post->ID, 'premio', true);
        $contest_taxonomy = get_term($contest_id, 'premio');
        $permalink = site_url()."/".$contest_taxonomy->slug."/".$post->post_name."/";
    }
    return $permalink;                    
}


function vcsc_acf_google_map_api($api)
{
    $api['key']= get_option('vcsc_gmaps_key', '');
    return $api;
}

add_filter('acf/fields/google_map/api', 'vcsc_acf_google_map_api');



function vcsc_get_map_data($candidate_id){
    $maps = get_post_meta($candidate_id, 'mapa', true);
    if($maps){
        $lat = $maps['lat'];
        $lng = $maps['lng'];

        return array('lat' => $lat,'lng' => $lng,'title' => get_the_title($candidate_id));

    }
    return false;
   
}



/**Replace domain */
function vcsc_replace_domain($content)
{
    if (!is_admin() && !vc_sc_is_login_page()) {
        $urlpars=parse_url($content);
        $path = $urlpars["path"];
        $cleared_path = preg_replace('/((https:\/\/premiogastronomico\.abc\.es\/)|(https:\/\/(.+)((premiogastronomico2022|premiogastronomico|premio-gastronomico)\/)))/m',"/",$content);

        if ($cleared_path != $content) {
            return get_option('vcsc_domain'). $cleared_path;
        }
    }
    return $content;
}

add_filter('script_uri', 'vcsc_replace_domain');
add_filter('stylesheet_uri', 'vcsc_replace_domain');
add_filter('bloginfo_url', 'vcsc_replace_domain');
add_filter('bloginfo', 'vcsc_replace_domain');
add_filter('post_link', 'vcsc_replace_domain');
add_filter('category_link', 'vcsc_replace_domain');
add_filter('category_feed_link', 'vcsc_replace_domain');
add_filter('wp_get_attachment_url', 'vcsc_replace_domain');
add_filter('wp_get_attachment_thumb_url', 'vcsc_replace_domain');
add_filter('post_comments_feed_link', 'vcsc_replace_domain');
add_filter('author_link', 'vcsc_replace_domain');
add_filter('author_feed_link', 'vcsc_replace_domain');
add_filter('plugins_url', 'vcsc_replace_domain');
add_filter('bloginfo_rss', 'vcsc_replace_domain');
add_filter('home_url', 'vcsc_replace_domain');
add_filter('script_loader_src', 'vcsc_replace_domain');
add_filter('style_loader_src', 'vcsc_replace_domain');
add_filter('stylesheet_directory_uri', 'vcsc_replace_domain');
add_filter('site_url', 'vcsc_replace_domain');
add_filter('template_directory_uri', 'vcsc_replace_domain');
add_filter('esc_url', 'vcsc_replace_domain');
add_filter('post_type_link', 'vcsc_replace_domain');
add_filter( 'wp_get_attachment_image_src', 'vcsc_image_filter');

function vcsc_image_filter($image){
    $image[0] = get_option('vcsc_domain').$image[0];
    return $image;
}

add_filter( 'vcsc_jevelin_compress', 'vcsc_jevelin_compress');
function vcsc_jevelin_compress($css){
$css =  preg_replace('/url\(\/wp\-content/m','url('.get_option('vcsc_domain')."/wp-content",$css);
return $css;
}



/**
 * Replace /wp-content with domain prefix
 */
add_filter( 'the_content', 'vcsc_filter_content', 100 );
function vcsc_filter_content( $content ) {

   // if ( is_singular() && in_the_loop() && is_main_query() ) {

        $content = preg_replace('/\"\/wp\-content\//m','"'.get_option('vcsc_domain')."/wp-content/",$content);
    
        return $content;
  //  }

    return $content;
}




/**
 * Check is login page
 */
function vc_sc_is_login_page() {
      return in_array(
        $GLOBALS['pagenow'],
        array( 'wp-login.php', 'wp-register.php' ),
        true
      );
}
  