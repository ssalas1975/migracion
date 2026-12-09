<?php
die('pppppp');
if ( ! class_exists( 'VcSalsachilesCandidateGridItem' ) ) {

class VcSalsachilesCandidateGridItem extends WPBakeryShortCode {

    //Initialize Component
    function __construct() {
        add_action( 'init', array( $this, 'create_shortcode' ), 999 );
        add_shortcode( 'vc_salsachiles_candidates_grid', array( $this, 'render_shortcode' ) );

    }

    //Map Component--BACK
    public function create_shortcode() {
        // Stop all if VC is not enabled
        if ( !defined( 'WPB_VC_VERSION' ) ) {
            return;
        }

        // Map blockquote with vc_map()
    vc_map( array(
        'name'          => __('Grid de candidatos ', 'salsachiles'),
        'base'          => 'vc_salsachiles_candidates_grid',
        'description'  	=> __( '', 'salsachiles' ),
        'category'      => __( 'SalsaChiles Modules', 'salsachiles'),
        'params' => array(
            array(
                'type' => 'dropdown',
                'heading' => __( 'Categoría concurso', 'js_composer' ),
                'param_name' => 'contest_id',
                'value' => getVcShared( 'colors' ),
                'std' => 'grey',
                'dependency' => array(
                'element' => 'style',
                'value' => array(
                'vc_box_border',
                'vc_box_border_circle',
                'vc_box_outline',
                'vc_box_outline_circle'
                )
                ),
                'description' => __( 'Categoría concurso', 'js_composer' ),
                'param_holder_class' => 'vc_colored-dropdown'
                ),
        ),
    ));

    }


    //Render Component -- FRONT
    public function render_shortcode( $atts, $content, $tag ) {
        $atts = (shortcode_atts(array(
            'blockquote_cite'   => '',
            'quote_author'      => '',
            'extra_class'       => '',
            'element_id'        => ''
        ), $atts));


        //Content
        $content            = wpb_js_remove_wpautop($content, true);
        $quote_author       = esc_html($atts['quote_author']);

        //Cite Link
        $blockquote_source  = vc_build_link( $atts['blockquote_cite'] );
        $blockquote_title   = esc_html($blockquote_source["title"]);
        $blockquote_url     = esc_url( $blockquote_source['url'] );

        //Class and Id
        $extra_class        = esc_attr($atts['extra_class']);
        $element_id         = esc_attr($atts['element_id']);



        $output = '';
        $output .= '<div class="blockquote ' . $extra_class . '" id="' . $element_id . '" >';
        $output .= '<blockquote cite="' . $blockquote_url . '">';
        $output .= $content;
        $output .= '<footer>' . $quote_author . ' - <cite><a href="' . $blockquote_url . '">' . $blockquote_title . '</a></cite></footer>';
        $output .= '</blockquote>';
        $output .= '</div>';

        return $output;

    }

}

new VcSalsachilesBlockquote();

}
