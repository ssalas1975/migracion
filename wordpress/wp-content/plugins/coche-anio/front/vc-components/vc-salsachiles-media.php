<?php

if ( ! class_exists( 'VcSalsachilesMedia' ) ) {

class VcSalsachilesMedia extends WPBakeryShortCode {

    //Initialize Component
    function __construct() {
        add_action( 'init', array( $this, 'create_shortcode' ), 999 );
        add_shortcode( 'vc_salsachiles_media', array( $this, 'render_shortcode' ) );

    }

    //Map Component--BACK
    public function create_shortcode() {
        // Stop all if VC is not enabled
        if ( !defined( 'WPB_VC_VERSION' ) ) {
            return;
        }

        // Map blockquote with vc_map()
    vc_map( array(
        'name'          => __('Media', 'salsachiles'),
        'base'          => 'vc_salsachiles_media',
        'description'  	=> __( '', 'salsachiles' ),
        'category'      => __( 'SalsaChiles Modules', 'salsachiles'),
        'params' => array(

            array(
                "type" => "attach_image",
                "heading" => __( "Foto", 'salsachiles' ),
                "param_name" => "foto_contenido", // Important: Only one textarea_html param per content element allowed and it should have "content" as a "param_name"
                "description" => __( "", 'salsachiles' ),
                'group'         => __( 'Imagen', 'salsachiles'),
            ),
            array(
                "type" => "textfield",
                "heading" => __( "Pie foto", 'salsachiles' ),
                "param_name" => "piefoto", // Important: Only one textarea_html param per content element allowed and it should have "content" as a "param_name"
                "description" => __( "", 'salsachiles' ),
                'group'         => __( 'Imagen', 'salsachiles'),
            ),
            array(
                'type' => 'textfield',
                'heading' => __('Url Vídeo embebido', 'textdomain'),
                'param_name' => 'urlvideo',
                'group'         => __( 'Video', 'salsachiles')
            ),
            array(
                'type' => 'textfield',
                'heading' => __('Url Vídeo biblioteca', 'textdomain'),
                'param_name' => 'urlvideo2',
                'group'         => __( 'Video', 'salsachiles')
            )
        ),
    ));

    }


    //Render Component -- FRONT
    public function render_shortcode( $atts, $content, $tag ) {
        $atts = (shortcode_atts(array(
            'foto_contenido'   => '',
            'piefoto' => '',
            'urlvideo' => '',
            'urlvideo2' => '',
        ), $atts));


        // Attributes
        $foto_contenido = $atts['foto_contenido'];
        $foto = wp_get_attachment_image_src(intval($foto_contenido), 'full')[0];
        $piefoto = $atts['piefoto'];
        $urlvideo = $atts['urlvideo'];
        $urlvideo2 = $atts['urlvideo2'];


        // Output Code
        $output = '';
        $output .= '<div class="contenedorImagen" >
                    <figure>
                    <img src="'.$foto.'" alt="">
                    </figure>
                    <p>'.$piefoto.'</p>
                    </div>';

        $output .= '<div class="contenedorVideo" >
                    <iframe width="560" height="315" src="'.$urlvideo.'"></iframe>
                    </div>';

                    $output .= '<div class="contenedorVideo2">
                    <video width="320" height="240" controls>
                        <source src="'.$urlvideo2.'" type="video/mp4">
                    </div>';

        return $output;
    }

}

new VcSalsachilesMedia();

}