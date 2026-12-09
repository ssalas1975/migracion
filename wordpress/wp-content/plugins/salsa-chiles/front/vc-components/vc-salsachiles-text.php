<?php

if ( ! class_exists( 'VcSalsachilesText' ) ) {

class VcSalsachilesText extends WPBakeryShortCode {

    //Initialize Component
    function __construct() {
        add_action( 'init', array( $this, 'create_shortcode' ), 999 );
        add_shortcode( 'vc_salsachiles_text', array( $this, 'render_shortcode' ) );

    }

    //Map Component--BACK
    public function create_shortcode() {
        // Stop all if VC is not enabled
        if ( !defined( 'WPB_VC_VERSION' ) ) {
            return;
        }

        // Map blockquote with vc_map()
    vc_map( array(
        'name'          => __('Text', 'salsachiles'),
        'base'          => 'vc_salsachiles_text',
        'description'  	=> __( '', 'salsachiles' ),
        'category'      => __( 'SalsaChiles Modules', 'salsachiles'),
        'params' => array(
            array(
                'type'          => 'textfield',
                'heading'       => __( 'Campo texto', 'salsachiles' ),
                'param_name'    => 'campo_texto',
                'value'         => __( '', 'salsachiles' ),
                'description'   => __( 'Introduce un texto', 'salsachiles' ),
            ),
            array(
                'type'          => 'textfield',
                'heading'       => __( 'ID', 'salsachiles' ),
                'param_name'    => 'id',
                'value'             => __( '', 'salsachiles' ),
                'description'   => __( '', 'salsachiles' ),
                'group'         => __( 'Extra', 'salsachiles'),
            ),

            array(
                'type'          => 'textfield',
                'heading'       => __( 'Extra class', 'salsachiles' ),
                'param_name'    => 'extra_class',
                'value'             => __( '', 'salsachiles' ),
                'description'   => __( '', 'salsachiles' ),
                'group'         => __( 'Extra', 'salsachiles'),
            ),
        ),
    ));

    }


    //Render Component -- FRONT
    public function render_shortcode( $atts, $content, $tag ) {

         // Attributes
        $campo_texto = $atts['campo_texto'];
        $extra_class = $atts['extra_class'];
        $id  = $atts['id'];

        $output = '';
        $output .='<p class="texto' . $extra_class . '" id="' . $id . '">'.$campo_texto.'</p>';

        return $output;

    }

}

new VcSalsachilesText();

}


?>