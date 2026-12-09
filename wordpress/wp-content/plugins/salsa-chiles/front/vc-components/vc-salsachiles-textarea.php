<?php

if ( ! class_exists( 'VcSalsachilesTextarea' ) ) {

class VcSalsachilesTextarea extends WPBakeryShortCode {

    //Initialize Component
    function __construct() {
        add_action( 'init', array( $this, 'create_shortcode' ), 999 );
        add_shortcode( 'vc_salsachiles_textarea', array( $this, 'render_shortcode' ) );

    }

    //Map Component--BACK
    public function create_shortcode() {
        // Stop all if VC is not enabled
        if ( !defined( 'WPB_VC_VERSION' ) ) {
            return;
        }

        // Map blockquote with vc_map()
    vc_map( array(
        'name'          => __('Textarea', 'salsachiles'),
        'base'          => 'vc_salsachiles_textarea',
        'description'  	=> __( '', 'salsachiles' ),
        'category'      => __( 'SalsaChiles Modules', 'salsachiles'),
        'params' => array(

            array(
                "type" => "textarea_html",
                "heading" => __( "Contenido textarea", 'salsachiles' ),
                "param_name" => "content", // Important: Only one textarea_html param per content element allowed and it should have "content" as a "param_name"
                "value" => __( "<p>fdhdsfoafskifhsdfasdfaisfjiu</p>", 'salsachiles' ),
                "description" => __( "Introduce contenido", 'salsachiles' )
            )
        ),
    ));

    }


    //Render Component -- FRONT
    public function render_shortcode( $atts, $content, $tag ) {

        //Content
        $content = wpb_js_remove_wpautop($content, true);

        $output = '';
        $output .= $content;

        return $output;

    }

}

new VcSalsachilesTextarea();

}


?>