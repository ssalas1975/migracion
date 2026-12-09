<?php


function guiarestaurantes_create_taxonomies() {

	register_taxonomy(
		'tipo-cocina',
		'post',
		array(
			'label' => __( 'Tipo de cocina' ),
			'rewrite' => array( 'slug' => 'tipo-cocina' ),
            'hierarchical' => true,
            'meta_box_cb'=> false,
            'name'          => 'Tipos de cocina',
			'singular_name' => 'Tipo de cocina',
			'search_items'  => 'Buscar tipos de cocina',
			'edit_item'     => 'Editar tipo de cocina',
			'add_new_item'  => 'Añadir tipo de cocina',
            'show_in_nav_menus' => true
		)
	);

    register_taxonomy(
		'rango-precio',
		'post',
		array(
			'label' => __( 'Rango de precio' ),
			'rewrite' => array( 'slug' => 'rango-precio' ),
            'hierarchical' => true,
            'meta_box_cb'=> false,
            'name'          => 'Rangos de precio',
			'singular_name' => 'Rango de precio',
			'search_items'  => 'Buscar Rango de precio',
			'edit_item'     => 'Editar Rango de precio',
			'add_new_item'  => 'Añadir Rango de precio',
            'show_in_nav_menus' => true
		)
	);

    register_taxonomy(
       'provincia',
       'post',
       array(
           'label' => __( 'Provincia' ),
           'rewrite' => array( 'slug' => 'provincia' ),
           'hierarchical' => true,
           'meta_box_cb'=> false,
            'name'          => 'Provincias',
			'singular_name' => 'Provincia',
			'search_items'  => 'Buscar Provincia',
			'edit_item'     => 'Editar Provincia',
			'add_new_item'  => 'Añadir Provincia'
       )
   );



    register_taxonomy(
		'localidad',
		'post',
		array(
			'label' => __( 'Localidad' ),
			'rewrite' => array( 'slug' => '','with_front' => false ),
            'hierarchical' => true,
            'meta_box_cb'=> false,
             'name'          => 'Localidades',
			'singular_name' => 'Localidad',
			'search_items'  => 'Buscar Localidad',
			'edit_item'     => 'Editar Localidad',
			'add_new_item'  => 'Añadir Localidad',
            'show_in_nav_menus' => true
		)
	);



}
add_action( 'init', 'guiarestaurantes_create_taxonomies' );

?>