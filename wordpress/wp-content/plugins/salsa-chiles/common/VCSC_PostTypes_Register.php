<?php


class VCSC_PostTypes_Register
{

    /**
     * Constructor
     */
    public function __construct()
    {
        $this->init();
    }

    /**
     * initialize class. Subscribe to WP Hooks
     */
    public function init()
    {
        add_action('init', array($this, 'register'));
    }


    /**
     * Implements abstract/interface method from parent class
     */
    public function register()
    {
        $this->register_post_types();
        $this->register_taxonomies();
        $this->register_fields();
    }

    /**
     * Register fields
     */
    public function register_fields(){



            acf_add_local_field_group(array(
                'key' => 'group_62f614838abcf',
                'title' => 'Candidato',
                'fields' => array(
                    array(
                        'key' => 'field_6321b33741b75',
                        'label' => 'Premio',
                        'name' => 'premio',
                        'type' => 'taxonomy',
                        'instructions' => '',
                        'required' => 0,
                        'conditional_logic' => 0,
                        'wrapper' => array(
                            'width' => '',
                            'class' => '',
                            'id' => '',
                        ),
                        'taxonomy' => 'premio',
                        'field_type' => 'select',
                        'allow_null' => 0,
                        'add_term' => 0,
                        'save_terms' => 1,
                        'load_terms' => 0,
                        'return_format' => 'id',
                        'multiple' => 0,
                    ),
                    array(
                        'key' => 'field_632c0c5616040',
                        'label' => 'Nombre restaurante',
                        'name' => 'nombre_restaurante',
                        'type' => 'text',
                        'instructions' => '',
                        'required' => 1,
                        'conditional_logic' => array(
                            array(
                                array(
                                    'field' => 'field_6321b33741b75',
                                    'operator' => '>',
                                    'value' => '48',
                                ),
                            ),
                        ),
                        'wrapper' => array(
                            'width' => '',
                            'class' => '',
                            'id' => '',
                        ),
                        'default_value' => '',
                        'placeholder' => '',
                        'prepend' => '',
                        'append' => '',
                        'maxlength' => '',
                    ),
                    array(
                        'key' => 'field_62f616721ba19',
                        'label' => 'ID Candidato GeC',
                        'name' => 'id_gce',
                        'type' => 'text',
                        'instructions' => '',
                        'required' => 1,
                        'conditional_logic' => 0,
                        'wrapper' => array(
                            'width' => '',
                            'class' => '',
                            'id' => '',
                        ),
                        'default_value' => '',
                        'placeholder' => '',
                        'prepend' => '',
                        'append' => '',
                        'maxlength' => '',
                    ),
                    array(
                        'key' => 'field_632c16c4cf1e8',
                        'label' => 'Mapa',
                        'name' => 'mapa',
                        'type' => 'google_map',
                        'instructions' => '',
                        'required' => 0,
                        'conditional_logic' => 0,
                        'wrapper' => array(
                            'width' => '',
                            'class' => '',
                            'id' => '',
                        ),
                        'center_lat' => '40.416775',
                        'center_lng' => '-3.703790',
                        'zoom' => '',
                        'height' => '',
                    ),
                    array(
                        'key' => 'field_62f6148bcefd3',
                        'label' => 'Localidad',
                        'name' => 'localidad',
                        'type' => 'text',
                        'instructions' => '',
                        'required' => 1,
                        'conditional_logic' => 0,
                        'wrapper' => array(
                            'width' => '',
                            'class' => '',
                            'id' => '',
                        ),
                        'default_value' => '',
                        'placeholder' => '',
                        'prepend' => '',
                        'append' => '',
                        'maxlength' => '',
                    ),
                    array(
                        'key' => 'field_62f614cfcefd4',
                        'label' => 'Provincia',
                        'name' => 'provincia',
                        'type' => 'select',
                        'instructions' => '',
                        'required' => 1,
                        'conditional_logic' => 0,
                        'wrapper' => array(
                            'width' => '',
                            'class' => '',
                            'id' => '',
                        ),
                        'choices' => array(
                            'Albacete' => 'Albacete',
                            'Alicante' => 'Alicante',
                            'Almería' => 'Almería',
                            'Álava' => 'Álava',
                            'Asturias' => 'Asturias',
                            'Ávila' => 'Ávila',
                            'Badajoz' => 'Badajoz',
                            'Illes Balears' => 'Illes Balears',
                            'Barcelona' => 'Barcelona',
                            'Bizkaia' => 'Bizkaia',
                            'Burgos' => 'Burgos',
                            'Cáceres' => 'Cáceres',
                            'Cádiz' => 'Cádiz',
                            'Cantabria' => 'Cantabria',
                            'Castellón' => 'Castellón',
                            'Ciudad Real' => 'Ciudad Real',
                            'Córdoba' => 'Córdoba',
                            'A Coruña' => 'A Coruña',
                            'Cuenca' => 'Cuenca',
                            'Gipuzkoa' => 'Gipuzkoa',
                            'Girona' => 'Girona',
                            'Granada' => 'Granada',
                            'Guadalajara' => 'Guadalajara',
                            'Huelva' => 'Huelva',
                            'Huesca' => 'Huesca',
                            'Jaén' => 'Jaén',
                            'León' => 'León',
                            'Lleida' => 'Lleida',
                            'Lugo' => 'Lugo',
                            'Madrid' => 'Madrid',
                            'Málaga' => 'Málaga',
                            'Murcia' => 'Murcia',
                            'Navarra' => 'Navarra',
                            'Ourense' => 'Ourense',
                            'Palencia' => 'Palencia',
                            'Las Palmas' => 'Las Palmas',
                            'Pontevedra' => 'Pontevedra',
                            'La Rioja' => 'La Rioja',
                            'Salamanca' => 'Salamanca',
                            'Santa Cruz de Tenerife' => 'Santa Cruz de Tenerife',
                            'Segovia' => 'Segovia',
                            'Sevilla' => 'Sevilla',
                            'Soria' => 'Soria',
                            'Tarragona' => 'Tarragona',
                            'Teruel' => 'Teruel',
                            'Toledo' => 'Toledo',
                            'Valencia' => 'Valencia',
                            'Valladolid' => 'Valladolid',
                            'Zamora' => 'Zamora',
                            'Zaragoza' => 'Zaragoza',
                            'Ceuta' => 'Ceuta',
                            'Melilla' => 'Melilla',
                        ),
                        'default_value' => false,
                        'allow_null' => 0,
                        'multiple' => 0,
                        'ui' => 0,
                        'return_format' => 'value',
                        'ajax' => 0,
                        'placeholder' => '',
                    ),
                    array(
                        'key' => 'field_62f614efcefd5',
                        'label' => 'Dirección',
                        'name' => 'direccion',
                        'type' => 'text',
                        'instructions' => '',
                        'required' => 0,
                        'conditional_logic' => 0,
                        'wrapper' => array(
                            'width' => '',
                            'class' => '',
                            'id' => '',
                        ),
                        'default_value' => '',
                        'placeholder' => '',
                        'prepend' => '',
                        'append' => '',
                        'maxlength' => '',
                    ),
                    array(
                        'key' => 'field_62f614f6cefd6',
                        'label' => 'Teléfono',
                        'name' => 'telefono',
                        'type' => 'text',
                        'instructions' => '',
                        'required' => 0,
                        'conditional_logic' => 0,
                        'wrapper' => array(
                            'width' => '',
                            'class' => '',
                            'id' => '',
                        ),
                        'default_value' => '',
                        'placeholder' => '',
                        'prepend' => '',
                        'append' => '',
                        'maxlength' => '',
                    ),
                    array(
                        'key' => 'field_62f614f6cefd5',
                        'label' => 'eMail',
                        'name' => 'email',
                        'type' => 'text',
                        'instructions' => '',
                        'required' => 0,
                        'conditional_logic' => 0,
                        'wrapper' => array(
                            'width' => '',
                            'class' => '',
                            'id' => '',
                        ),
                        'default_value' => '',
                        'placeholder' => '',
                        'prepend' => '',
                        'append' => '',
                        'maxlength' => '',
                    ),
                    array(
                        'key' => 'field_62f614fecefd7',
                        'label' => 'Web',
                        'name' => 'web',
                        'type' => 'url',
                        'instructions' => '',
                        'required' => 0,
                        'conditional_logic' => 0,
                        'wrapper' => array(
                            'width' => '',
                            'class' => '',
                            'id' => '',
                        ),
                        'default_value' => '',
                        'placeholder' => '',
                    ),
                    
                ),
                'location' => array(
                    array(
                        array(
                            'param' => 'post_type',
                            'operator' => '==',
                            'value' => 'candidato',
                        ),
                    ),
                ),
                'menu_order' => 0,
                'position' => 'normal',
                'style' => 'default',
                'label_placement' => 'top',
                'instruction_placement' => 'label',
                'hide_on_screen' => '',
                'active' => true,
                'description' => '',
                'show_in_rest' => 0,
            ));
            
            
            
            acf_add_local_field_group(array(
                'key' => 'group_62e772ee12a57',
                'title' => 'Premio',
                'fields' => array(
                    array(
                        'key' => 'field_62e772f41c6ec',
                        'label' => 'Id Concurso GCE',
                        'name' => 'id_gce',
                        'type' => 'number',
                        'instructions' => 'Identificador del concurso en la herramienta de Concursos y Encuestas del grupo+',
                        'required' => 1,
                        'conditional_logic' => 0,
                        'wrapper' => array(
                            'width' => '',
                            'class' => '',
                            'id' => '',
                        ),
                        'default_value' => '',
                        'placeholder' => '',
                        'prepend' => '',
                        'append' => '',
                        'min' => '',
                        'max' => '',
                        'step' => '',
                    ),
                ),
                'location' => array(
                    array(
                        array(
                            'param' => 'taxonomy',
                            'operator' => '==',
                            'value' => 'premio',
                        ),
                    ),
                ),
                'menu_order' => 0,
                'position' => 'normal',
                'style' => 'default',
                'label_placement' => 'top',
                'instruction_placement' => 'label',
                'hide_on_screen' => '',
                'active' => true,
                'description' => '',
                'show_in_rest' => 0,
            ));
            
            
            
      
    }


    /**
     * Register post types
     */
    public function register_post_types(){

        $labels = [
            "name" => __( "Candidatos", "custom-post-type-ui" ),
            "singular_name" => __( "Candidato", "custom-post-type-ui" ),
        ];
    
    
    
       $args = [
            "label" => __( "Candidatos", "custom-post-type-ui" ),
            "labels" => $labels,
            "description" => "",
            "public" => true,
            "publicly_queryable" => true,
            "show_ui" => true,
            "show_in_rest" => true,
            "rest_base" => "",
            "rest_controller_class" => "WP_REST_Posts_Controller",
            "has_archive" => false,
            "show_in_menu" => true,
            "show_in_nav_menus" => true,
            "delete_with_user" => false,
            "exclude_from_search" => false,
            "capability_type" => "post",
            "map_meta_cap" => true,
            "hierarchical" => false,
            "can_export" => false,
            "rewrite" => [ "slug" => "candidato", "with_front" => false ],
            "query_var" => true,
            "supports" => [ "title", "editor", "thumbnail" ],
            "show_in_graphql" => false,
        ];
       register_post_type( "candidato", $args );


    }

    /**
     * Register taxonomies
     */
    public function register_taxonomies(){

        $labels = [
            "name" => __("Premios", "custom-post-type-ui"),
            "singular_name" => __("Premio", "custom-post-type-ui"),
        ];
        
        
        
        
        $args = [
            "label" => __("Premios", "custom-post-type-ui"),
            "labels" => $labels,
            "public" => true,
            "publicly_queryable" => true,
            "hierarchical" => false,
            "show_ui" => true,
            "show_in_menu" => true,
            "show_in_nav_menus" => true,
            "query_var" => true,
            "rewrite" => ['slug' => 'premio', 'with_front' => true, ],
            "show_admin_column" => false,
            "show_in_rest" => true,
            "show_tagcloud" => false,
            "rest_base" => "premio",
            "rest_controller_class" => "WP_REST_Terms_Controller",
            "show_in_quick_edit" => false,
            "sort" => false,
            "show_in_graphql" => false,
        ];
        register_taxonomy("premio", ["candidato"], $args);

    }
    
    

}

