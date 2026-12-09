<?php
class Guia_Subscribe extends WP_Widget {

    function __construct() {
        parent::__construct(
           'guiarestaurantes_widget_suscribe',
           "GR: Suscribete Full width",
           array (
               'description' =>'Modulo horizontal de suscripción',
               'amp_required'=>true
           )

       );

    }

    function form( $instance ) {

    }
    function update( $new_instance, $old_instance ) {


    }


    function widget( $args, $instance ) {
        guiarestaurantes_get_template_part("common/fullwidth","author");
    }



    public static function register()
    {
        register_widget( __CLASS__ );
    }
}


