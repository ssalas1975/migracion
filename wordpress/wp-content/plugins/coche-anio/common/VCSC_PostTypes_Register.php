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

        if ( ! function_exists( 'acf_add_local_field_group' ) ) {
            return;
        }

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
                        'key' => 'field_632c2g6616040',
                        'label' => 'Nombre candidato',
                        'name' => 'nombre_candidato',
                        'type' => 'text',
                        'instructions' => '',
                        'required' => 1,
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
                        'key' => 'field_62f536721ba19',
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
                        'key' => 'field_62dr14efcefd5',
                        'label' => 'Subitulo',
                        'name' => 'subtitulo_candidato',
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
                   			'key' => 'field_6aa32w251f6e7',
                   			'label' => 'Descripción del vehículo',
                   			'name' => 'descripcion_del_vehiculo',
                   			'type' => 'wysiwyg',
                   			'instructions' => '',
                   			'required' => 0,
                   			'conditional_logic' => 0,
                   			'wrapper' => array(
                    				'width' => '',
                    				'class' => '',
                    				'id' => '',
                   			),
                   			'default_value' => '',
                   			'tabs' => 'all',
                   			'toolbar' => 'full',
                   			'media_upload' => 1,
                   			'delay' => 0,
                    		),
                    		array(
                   			'key' => 'field_6aa3bgtb1f6e8',
                   			'label' => 'Motores',
                   			'name' => 'motores',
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
                   			'key' => 'field_6qq3b95e1f6e9',
                   			'label' => 'Consumo',
                   			'name' => 'consumo',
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
                   			'key' => 'field_6aa3b96y1f6ea',
                   			'label' => 'Dimensiones largo/ancho/alto',
                   			'name' => 'dimensiones_largoanchoalto',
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
                   			'key' => 'field_6w23b9791f6eb',
                   			'label' => 'Maletero',
                   			'name' => 'maletero',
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
                   			'key' => 'field_6aa9i9831f6ec',
                   			'label' => 'Precio',
                   			'name' => 'precio',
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

                ),
                // 'fields' => array(
                //     array(
                //         'key' => 'field_6321b33741b75',
                //         'label' => 'Premio',
                //         'name' => 'premio',
                //         'type' => 'taxonomy',
                //         'instructions' => '',
                //         'required' => 0,
                //         'conditional_logic' => 0,
                //         'wrapper' => array(
                //             'width' => '',
                //             'class' => '',
                //             'id' => '',
                //         ),
                //         'taxonomy' => 'premio',
                //         'field_type' => 'select',
                //         'allow_null' => 0,
                //         'add_term' => 0,
                //         'save_terms' => 1,
                //         'load_terms' => 0,
                //         'return_format' => 'id',
                //         'multiple' => 0,
                //     ),
                //     array(
                //         'key' => 'field_62gf44efcefd5',
                //         'label' => 'Nombre candidato',
                //         'name' => 'nombre_candidato',
                //         'type' => 'text',
                //         'instructions' => '',
                //         'required' => 0,
                //         'conditional_logic' => 0,
                //         'wrapper' => array(
                //             'width' => '',
                //             'class' => '',
                //             'id' => '',
                //         ),
                //         'default_value' => '',
                //         'placeholder' => '',
                //         'prepend' => '',
                //         'append' => '',
                //         'maxlength' => '',
                //     ),
                //     // array(
                //     //     'key' => 'field_6323gc5616040',
                //     //     'label' => 'Nombre candidato',
                //     //     'name' => 'nombre_candidato',
                //     //     'type' => 'text',
                //     //     'instructions' => '',
                //     //     'required' => 1,
                //     //     'conditional_logic' => array(
                //     //         array(
                //     //             array(
                //     //                 'field' => 'field_6321b33741b75',
                //     //                 'operator' => '>',
                //     //                 'value' => '48',
                //     //             ),
                //     //         ),
                //     //     ),
                //     //     'wrapper' => array(
                //     //         'width' => '',
                //     //         'class' => '',
                //     //         'id' => '',
                //     //     ),
                //     //     'default_value' => '',
                //     //     'placeholder' => '',
                //     //     'prepend' => '',
                //     //     'append' => '',
                //     //     'maxlength' => '',
                //     // ),
                //     array(
                //         'key' => 'field_62f614efcefd5',
                //         'label' => 'Subitulo',
                //         'name' => 'subtitulo_candidato',
                //         'type' => 'text',
                //         'instructions' => '',
                //         'required' => 0,
                //         'conditional_logic' => 0,
                //         'wrapper' => array(
                //             'width' => '',
                //             'class' => '',
                //             'id' => '',
                //         ),
                //         'default_value' => '',
                //         'placeholder' => '',
                //         'prepend' => '',
                //         'append' => '',
                //         'maxlength' => '',
                //     ),
                //     array(
                //         'key' => 'field_62f616721ba19',
                //         'label' => 'ID Candidato GeC',
                //         'name' => 'id_gce',
                //         'type' => 'text',
                //         'instructions' => '',
                //         'required' => 1,
                //         'conditional_logic' => 0,
                //         'wrapper' => array(
                //             'width' => '',
                //             'class' => '',
                //             'id' => '',
                //         ),
                //         'default_value' => '',
                //         'placeholder' => '',
                //         'prepend' => '',
                //         'append' => '',
                //         'maxlength' => '',
                //     ),
                //     array(
                //    			'key' => 'field_6aa3b9251f6e7',
                //    			'label' => 'Descripción del vehículo',
                //    			'name' => 'descripcion_del_vehiculo',
                //    			'type' => 'wysiwyg',
                //    			'instructions' => '',
                //    			'required' => 0,
                //    			'conditional_logic' => 0,
                //    			'wrapper' => array(
                //     				'width' => '',
                //     				'class' => '',
                //     				'id' => '',
                //    			),
                //    			'default_value' => '',
                //    			'tabs' => 'all',
                //    			'toolbar' => 'full',
                //    			'media_upload' => 1,
                //    			'delay' => 0,
                //     		),
                //     		array(
                //    			'key' => 'field_6aa3b94b1f6e8',
                //    			'label' => 'Silueta y proporciones',
                //    			'name' => 'silueta_proporciones',
                //    			'type' => 'text',
                //    			'instructions' => '',
                //    			'required' => 0,
                //    			'conditional_logic' => 0,
                //    			'wrapper' => array(
                //     				'width' => '',
                //     				'class' => '',
                //     				'id' => '',
                //    			),
                //    			'default_value' => '',
                //    			'placeholder' => '',
                //    			'prepend' => '',
                //    			'append' => '',
                //    			'maxlength' => '',
                //     		),
                //     		array(
                //    			'key' => 'field_6aa3b95e1f6e9',
                //    			'label' => 'Identidad y detalles',
                //    			'name' => 'identidad_detalles',
                //    			'type' => 'text',
                //    			'instructions' => '',
                //    			'required' => 0,
                //    			'conditional_logic' => 0,
                //    			'wrapper' => array(
                //     				'width' => '',
                //     				'class' => '',
                //     				'id' => '',
                //    			),
                //    			'default_value' => '',
                //    			'placeholder' => '',
                //    			'prepend' => '',
                //    			'append' => '',
                //    			'maxlength' => '',
                //     		),
                //     		array(
                //    			'key' => 'field_6aa3b96a1f6ea',
                //    			'label' => 'Colores y acabados',
                //    			'name' => 'colores_acabados',
                //    			'type' => 'text',
                //    			'instructions' => '',
                //    			'required' => 0,
                //    			'conditional_logic' => 0,
                //    			'wrapper' => array(
                //     				'width' => '',
                //     				'class' => '',
                //     				'id' => '',
                //    			),
                //    			'default_value' => '',
                //    			'placeholder' => '',
                //    			'prepend' => '',
                //    			'append' => '',
                //    			'maxlength' => '',
                //     		),
                //     		array(
                //    			'key' => 'field_6aa3b9791f6eb',
                //    			'label' => 'Diseño interior',
                //    			'name' => 'disenio_interior',
                //    			'type' => 'text',
                //    			'instructions' => '',
                //    			'required' => 0,
                //    			'conditional_logic' => 0,
                //    			'wrapper' => array(
                //     				'width' => '',
                //     				'class' => '',
                //     				'id' => '',
                //    			),
                //    			'default_value' => '',
                //    			'placeholder' => '',
                //    			'prepend' => '',
                //    			'append' => '',
                //    			'maxlength' => '',
                //     		),
                //     		array(
                //    			'key' => 'field_6aa3b9831f6ec',
                //    			'label' => 'Precio',
                //    			'name' => 'precio',
                //    			'type' => 'text',
                //    			'instructions' => '',
                //    			'required' => 0,
                //    			'conditional_logic' => 0,
                //    			'wrapper' => array(
                //     				'width' => '',
                //     				'class' => '',
                //     				'id' => '',
                //    			),
                //    			'default_value' => '',
                //    			'placeholder' => '',
                //    			'prepend' => '',
                //    			'append' => '',
                //    			'maxlength' => '',
                //     		),

                // ),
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
                    'key' => 'group_62f611648abcf',
                    'title' => 'Mejor Coche',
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
                            'key' => 'field_632c2g6616040',
                            'label' => 'Nombre candidato',
                            'name' => 'nombre_candidato',
                            'type' => 'text',
                            'instructions' => '',
                            'required' => 1,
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
                            'key' => 'field_62f536721ba19',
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
                            'key' => 'field_62dr14efcefd5',
                            'label' => 'Subitulo',
                            'name' => 'subtitulo_candidato',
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
                       			'key' => 'field_6aa32w251f6e7',
                       			'label' => 'Descripción del vehículo',
                       			'name' => 'descripcion_del_vehiculo',
                       			'type' => 'wysiwyg',
                       			'instructions' => '',
                       			'required' => 0,
                       			'conditional_logic' => 0,
                       			'wrapper' => array(
                        				'width' => '',
                        				'class' => '',
                        				'id' => '',
                       			),
                       			'default_value' => '',
                       			'tabs' => 'all',
                       			'toolbar' => 'full',
                       			'media_upload' => 1,
                       			'delay' => 0,
                        		),
                        		array(
                       			'key' => 'field_6aa3bgtb1f6e8',
                       			'label' => 'Motores',
                       			'name' => 'motores',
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
                       			'key' => 'field_6qq3b95e1f6e9',
                       			'label' => 'Consumo',
                       			'name' => 'consumo',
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
                       			'key' => 'field_6aa3b96y1f6ea',
                       			'label' => 'Dimensiones largo/ancho/alto',
                       			'name' => 'dimensiones_largoanchoalto',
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
                       			'key' => 'field_6w23b9791f6eb',
                       			'label' => 'Maletero',
                       			'name' => 'maletero',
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
                       			'key' => 'field_6aa9i9831f6ec',
                       			'label' => 'Precio',
                       			'name' => 'precio',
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

                    ),
                    'location' => array(
                    		array(
                     			array(
                      				'param' => 'post_type',
                      				'operator' => '==',
                      				'value' => 'mejorcoche',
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


            acf_add_local_field_group(array(
            	'key' => 'group_6ad0a7bd1eae7',
            	'title' => 'historico',
            	'fields' => array(
            		array(
            			'key' => 'field_6ad0b31437aba',
            			'label' => 'En que año gano',
            			'name' => 'winneryear',
            			'type' => 'number',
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
            			'min' => '',
            			'max' => '',
            			'step' => '',
            		),
            		array(
            			'key' => 'field_6ad0a7e12413f',
            			'label' => 'Título',
            			'name' => 'titulo',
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
            			'key' => 'field_6ad0a7c12413e',
            			'label' => 'Subtítulo',
            			'name' => 'subtitulo',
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
            			'key' => 'field_6ad0a7eb24140',
            			'label' => 'Descripción',
            			'name' => 'descripcion',
            			'type' => 'wysiwyg',
            			'instructions' => '',
            			'required' => 0,
            			'conditional_logic' => 0,
            			'wrapper' => array(
            				'width' => '',
            				'class' => '',
            				'id' => '',
            			),
            			'default_value' => '',
            			'tabs' => 'all',
            			'toolbar' => 'full',
            			'media_upload' => 1,
            			'delay' => 0,
            		),
            	),
            	'location' => array(
            		array(
            			array(
            				'param' => 'post_type',
            				'operator' => '==',
            				'value' => 'mejordisenohistorico',
            			),
            		),
            	),
            	'menu_order' => 0,
            	'position' => 'normal',
            	'style' => 'default',
            	'label_placement' => 'top',
            	'instruction_placement' => 'label',
            	'hide_on_screen' => array(
            		0 => 'the_content',
            	),
            	'active' => true,
            	'description' => '',
            	'show_in_rest' => 0,
            ));

            acf_add_local_field_group(array(
            	'key' => 'group_6kd0a7bd1eae7',
            	'title' => 'historico',
            	'fields' => array(
            		array(
            			'key' => 'field_6qd0b31437aba',
            			'label' => 'En que año gano',
            			'name' => 'winneryear',
            			'type' => 'number',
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
            			'min' => '',
            			'max' => '',
            			'step' => '',
            		),
            		array(
            			'key' => 'field_6kd0a7e12413f',
            			'label' => 'Título',
            			'name' => 'titulo',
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
            			'key' => 'field_6wd0a7c12413e',
            			'label' => 'Subtítulo',
            			'name' => 'subtitulo',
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
            			'key' => 'field_6gd0a7eb24140',
            			'label' => 'Descripción',
            			'name' => 'descripcion',
            			'type' => 'wysiwyg',
            			'instructions' => '',
            			'required' => 0,
            			'conditional_logic' => 0,
            			'wrapper' => array(
            				'width' => '',
            				'class' => '',
            				'id' => '',
            			),
            			'default_value' => '',
            			'tabs' => 'all',
            			'toolbar' => 'full',
            			'media_upload' => 1,
            			'delay' => 0,
            		),
            	),
            	'location' => array(
            		array(
            			array(
            				'param' => 'post_type',
            				'operator' => '==',
            				'value' => 'mejorcochehistorico',
            			),
            		),
            	),
            	'menu_order' => 0,
            	'position' => 'normal',
            	'style' => 'default',
            	'label_placement' => 'top',
            	'instruction_placement' => 'label',
            	'hide_on_screen' => array(
            		0 => 'the_content',
            	),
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
            "name" => __( "Mejor Diseño", "custom-post-type-ui" ),
            "singular_name" => __( "Mejor Diseño", "custom-post-type-ui" ),
        ];

       $args = [
            "label" => __( "Mejor Diseño", "custom-post-type-ui" ),
            "labels" => $labels,
            "description" => "",
            "public" => true,
            "publicly_queryable" => true,
            "show_ui" => true,
            "show_in_rest" => true,
            "rest_base" => "",
            "rest_controller_class" => "WP_REST_Posts_Controller",
            "has_archive" => false,
            'menu_icon'   => 'dashicons-car',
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
            "supports" => [ "title", "thumbnail" ],
            "show_in_graphql" => false,
        ];
       register_post_type( "candidato", $args );


       $labels = [
           "name" => __( "Mejor Coche", "custom-post-type-ui" ),
           "singular_name" => __( "Mejor Coche", "custom-post-type-ui" ),
       ];

      $args = [
           "label" => __( "Mejor Coche", "custom-post-type-ui" ),
           "labels" => $labels,
           "description" => "",
           "public" => true,
           "publicly_queryable" => true,
           "show_ui" => true,
           "show_in_rest" => true,
           "rest_base" => "",
           "rest_controller_class" => "WP_REST_Posts_Controller",
           "has_archive" => false,
           'menu_icon'   => 'dashicons-car',
           "show_in_menu" => true,
           "show_in_nav_menus" => true,
           "delete_with_user" => false,
           "exclude_from_search" => false,
           "capability_type" => "post",
           "map_meta_cap" => true,
           "hierarchical" => false,
           "can_export" => false,
           "rewrite" => [ "slug" => "mejorcoche", "with_front" => false ],
           "query_var" => true,
           "supports" => [ "title", "thumbnail" ],
           "show_in_graphql" => false
         ];
         register_post_type( "mejorcoche", $args );

         $labels = [
              "name" => __( "Mejor Diseño Historio", "custom-post-type-ui" ),
              "singular_name" => __( "Mejor Diseño Historio", "custom-post-type-ui" ),
          ];
          $args = [
              "label" => __( "Mejor Diseño Historio", "custom-post-type-ui" ),
              "labels" => $labels,
              "description" => "",
              "public" => true,
              "publicly_queryable" => true,
              "show_ui" => true,
              "show_in_rest" => true,
              "rest_base" => "",
              "rest_controller_class" => "WP_REST_Posts_Controller",
              "has_archive" => false,
              'menu_icon'   => 'dashicons-car',
              "show_in_menu" => true,
              "show_in_nav_menus" => true,
              "delete_with_user" => false,
              "exclude_from_search" => false,
              "capability_type" => "post",
              "map_meta_cap" => true,
              "hierarchical" => false,
              "can_export" => false,
              "rewrite" => [ "slug" => "mejor-diseno-historio", "with_front" => false ],
              "query_var" => true,
              "supports" => [ "title", "editor", "thumbnail" ],
              "show_in_graphql" => false,
          ];
          register_post_type( "mejordisenohistorico", $args );

         $labels = [
              "name" => __( "Mejor Coche Histórico", "custom-post-type-ui" ),
              "singular_name" => __( "Mejor Coche Histórico", "custom-post-type-ui" ),
          ];
          $args = [
              "label" => __( "Mejor Coche Histórico", "custom-post-type-ui" ),
              "labels" => $labels,
              "description" => "",
              "public" => true,
              "publicly_queryable" => true,
              "show_ui" => true,
              "show_in_rest" => true,
              "rest_base" => "",
              "rest_controller_class" => "WP_REST_Posts_Controller",
              "has_archive" => false,
              'menu_icon'   => 'dashicons-car',
              "show_in_menu" => true,
              "show_in_nav_menus" => true,
              "delete_with_user" => false,
              "exclude_from_search" => false,
              "capability_type" => "post",
              "map_meta_cap" => true,
              "hierarchical" => false,
              "can_export" => false,
              "rewrite" => [ "slug" => "mejor-coche-historico", "with_front" => false ],
              "query_var" => true,
              "supports" => [ "title", "editor", "thumbnail" ],
              "show_in_graphql" => false,
          ];
          register_post_type( "mejorcochehistorico", $args );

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
         register_taxonomy("premio", ["candidato", "mejorcoche", "mejordisenohistorico", "mejorcochehistorico"], $args);


    }



}
