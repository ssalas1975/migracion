<?php
/**
 * Returns the 'premio' availables taxonomies
 */
function vcsc_get_premios_taxonomy(){
	return get_terms( array(
		'taxonomy' => 'premio',
		'hide_empty' => false,
	) );
}

/**
 * Returns the 'premio' availables taxonomies
 */
function vcsc__dummy_get_candidates_by_premio($premio_tax_id,$page = 0){
	return get_posts(array(
		'post_type' => 'post',
		'posts_per_page' => get_option( 'posts_per_page' ),
		'paged' => $page
	  ));
}

/**
 * Returns the 'premio' availables taxonomies
 */
function vcsc_get_candidates_by_premio($premio_tax_id,$page = 0){
	return get_posts(array(
		'post_type' => 'candidato',
		'posts_per_page' => get_option( 'posts_per_page' ),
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
