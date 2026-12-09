<?php

/**
 * Theme functions file
 */

/**
 * Enqueue parent theme styles first
 * Replaces previous method using @import
 * <http://codex.wordpress.org/Child_Themes>
 */

add_action('wp_enqueue_scripts', 'jevelin_child_enqueue', 99);
const PROFESIONAL_SALA_SLUG = "profesional-de-sala";

function jevelin_child_enqueue()
{
	wp_enqueue_style('jevelin-child-style', get_stylesheet_directory_uri() . '/style.css');
	wp_enqueue_script('jevelin-child-scripts', get_stylesheet_directory_uri() . '/js/scripts.js');
}

/**
 * Add your custom functions below
 */

/**
 * Permitir subida archivos svg
 */
function dmc_add_svg_mime_types($mimes)
{
	$mimes['svg'] = 'image/svg+xml';
	return $mimes;
}
add_filter('upload_mimes', 'dmc_add_svg_mime_types');



/**
 * Returns the 'premio' availables taxonomies
 */
function jevelin_vcsc_get_premios_taxonomy()
{
	return get_terms(array(
		'taxonomy' => 'premio',
		'hide_empty' => false,
	));
}

/**
 * Returns the 'premio' availables taxonomies
 */
function jevelin_vcsc__dummy_get_candidates_by_premio($premio_tax_id, $page = 0)
{
	return get_posts(array(
		'post_type' => 'post',
		'posts_per_page' => get_option('posts_per_page'),
		'paged' => $page
	));
}

/**
 * Returns the 'premio' availables taxonomies
 */
function jevelin_vcsc_get_candidates_by_premio($premio_tax_id, $page = 0)
{
  // $premio_tax_id = '90';
  if($premio_tax_id == '13' || $premio_tax_id == '12'){
    return get_posts(array(
   		'post_type' => array('candidato', 'mejorcoche', 'mejordisenohistorio', 'mejorcochehistorico'),
   		'posts_per_page' => get_option('posts_per_page'),
   		'paged' => $page,
   		'tax_query' => array(
   			array(
   				'taxonomy' => 'premio',
   				'field' => 'term_id',
   				'terms' => $premio_tax_id,
   				'include_children' => false
   			)
   		),
     'meta_key' => 'winneryear',
     'orderby' => 'meta_value_num',
     'meta_type' => 'NUMERIC',
     'order' => 'ASC'
   	));
  }else{
  	return get_posts(array(
  		'post_type' => array('candidato', 'mejorcoche', 'mejordisenohistorio', 'mejorcochehistorico'),
  		'posts_per_page' => get_option('posts_per_page'),
  		'paged' => $page,
  		'tax_query' => array(
  			array(
  				'taxonomy' => 'premio',
  				'field' => 'term_id',
  				'terms' => $premio_tax_id,
  				'include_children' => false
  			)
  		)
  	));
  }
}

/**
 * Returns contest_id from candidate post_id
 */
function get_gec_contest_id($candidate_id)
{
	$taxonomy_premio = get_term_by("term_id", get_post_meta($candidate_id, 'premio', true), 'premio');
	if ($taxonomy_premio) {
		return  get_field('id_gce', $taxonomy_premio);
	}

	return false;
}

/**
 * Checks if candidate is profesional
 */
function gec_is_profesional_sala($candidate_id)
{
	$taxonomy_premio = get_term_by("term_id", get_post_meta($candidate_id, 'premio', true), 'premio');
	return ($taxonomy_premio->slug == PROFESIONAL_SALA_SLUG);
}


/**
 * Create analytics array
 */
function jevelin_vcsc_get_analytics()
{

	global $wp_query;
	global $post;

	$analytics = array();

	$analytics["tipoContenidoA"] = "portadilla-premio-gastronomico";
	$analytics["tipoContenido"] = "portadilla";


	if (is_home() || is_front_page()) {
		$analytics["subseccion2"] = "";
		$analytics["subseccion3"] = "";
	} else {
		if (is_page()) {
			$analytics["subseccion2"] =  $post->post_name;
			$analytics["subseccion3"] = "";
		} else {
			$analytics["tipoContenidoA"] = "ficha-restaurante";
			$analytics["tipoContenido"] = "ficha";
			$analytics["subseccion2"] = get_term_by("term_id", get_post_meta(get_the_ID(), 'premio', true), 'premio')->slug;
			$analytics["subseccion3"] = $post->post_name;
		}
	}

	$analytics["titular"] = get_the_title();

	return $analytics;
}


add_action('admin_init', function () {
	// Redirect any user trying to access comments page
	global $pagenow;

	if ($pagenow === 'edit-comments.php') {
		wp_redirect(admin_url());
		exit;
	}

	// Remove comments metabox from dashboard
	remove_meta_box('dashboard_recent_comments', 'dashboard', 'normal');

	// Disable support for comments and trackbacks in post types
	foreach (get_post_types() as $post_type) {
		if (post_type_supports($post_type, 'comments')) {
			remove_post_type_support($post_type, 'comments');
			remove_post_type_support($post_type, 'trackbacks');
		}
	}
});

// Close comments on the front-end
add_filter('comments_open', '__return_false', 20, 2);
add_filter('pings_open', '__return_false', 20, 2);

// Hide existing comments
add_filter('comments_array', '__return_empty_array', 10, 2);

// Remove comments page in menu
add_action('admin_menu', function () {
	remove_menu_page('edit-comments.php');
});

// Remove comments links from admin bar
add_action('init', function () {
	if (is_admin_bar_showing()) {
		remove_action('admin_bar_menu', 'wp_admin_bar_comments_menu', 60);
	}
});



// if( is_admin()){

//   require_once('migracionposttype.php');
// }
