<?php

if( !defined('ABSPATH') ) exit;

// Register Custom Post Type bot
// Post Type Key: bot
function create_narrative_news_cpt() {
	$labels = array(
		'name' => __( 'Boletín', 'Post Type General Name', 'voc_narrative-news' ),
		'singular_name' => __( 'bot', 'Post Type Singular Name', 'voc_narrative-news' ),
		'menu_name' => __( 'Boletín', 'voc_narrative-news' ),
		'name_admin_bar' => __( 'bot', 'voc_narrative-news' ),
		'archives' => __( 'bot Archives', 'voc_narrative-news' ),
		'attributes' => __( 'bot Attributes', 'voc_narrative-news' ),
		'parent_item_colon' => __( 'Parent bot:', 'voc_narrative-news' ),
		'all_items' => __( 'Todos los Boletines', 'voc_narrative-news' ),
		'add_new_item' => __( 'Add New bot', 'voc_narrative-news' ),
		'add_new' => __( 'Añadir Nuevo', 'voc_narrative-news' ),
		'new_item' => __( 'New bot', 'voc_narrative-news' ),
		'edit_item' => __( 'Edit bot', 'voc_narrative-news' ),
		'update_item' => __( 'Update bot', 'voc_narrative-news' ),
		'view_item' => __( 'View bot', 'voc_narrative-news' ),
		'view_items' => __( 'View narrative-news', 'voc_narrative-news' ),
		'search_items' => __( 'Search bot', 'voc_narrative-news' ),
		'not_found' => __( 'Not found', 'voc_narrative-news' ),
		'not_found_in_trash' => __( 'Not found in Trash', 'voc_narrative-news' ),
		'featured_image' => __( 'Featured Image', 'voc_narrative-news' ),
		'set_featured_image' => __( 'Set featured image', 'voc_narrative-news' ),
		'remove_featured_image' => __( 'Remove featured image', 'voc_narrative-news' ),
		'use_featured_image' => __( 'Use as featured image', 'voc_narrative-news' ),
		'insert_into_item' => __( 'Insert into bot', 'voc_narrative-news' ),
		'uploaded_to_this_item' => __( 'Uploaded to this bot', 'voc_narrative-news' ),
		'items_list' => __( 'narrative-news list', 'voc_narrative-news' ),
		'items_list_navigation' => __( 'narrative-news list navigation', 'voc_narrative-news' ),
		'filter_items_list' => __( 'Filter narrative-news list', 'voc_narrative-news' ),
	);
	$args = array(
		'label' => __( 'bot', 'voc-narrative-news' ),
		'description' => __( 'Vocento narrative-news', 'voc_narrative-news' ),
		'labels' => $labels,
		'menu_icon' => 'dashicons-playlist-audio',
		'supports' => array('title', 'thumbnail' ),
		'taxonomies' => array('nuevosmedios'),
		'public' => true,
		'show_ui' => true,
		'show_in_menu' => true,
		'menu_position' => 5,
		'show_in_admin_bar' => true,
		'show_in_nav_menus' => true,
		'can_export' => true,
		'has_archive' => true,
		'hierarchical' => false,
		'exclude_from_search' => false,
		'show_in_rest' => true,
		'publicly_queryable' => true,
		'capability_type' => 'post',
	);
	register_post_type( 'narrative-new', $args );

}
add_action( 'init', 'create_narrative_news_cpt', 0 );


function narrative_news_taxonomy() {
    register_taxonomy(
        'nuevomedios',  //The name of the taxonomy. Name should be in slug form (must not contain capital letters or spaces).
        'narrative-new',        //post type name
        array(
            'hierarchical' => true,
			'labels' => $labels,
			'label' => 'Configuración Medio',  //Display name
			'query_var' => true,
        	'_builtin' =>true,
			'show_admin_column' => true
            // 'rewrite' => array(
            //     'slug' => 'nuevo_medio', // This controls the base slug that will display before each term
            //     'with_front' => false // Don't display the category base before
            // )
        )
    );
}
add_action( 'init', 'narrative_news_taxonomy');