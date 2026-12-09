<?php
/**
 *  VocentoWidgetLimit class
 *
 */


class VocentoWidgetLimit {


    /**
     * Widgets array.
     *
     * @since 2.8.0
     * @var array
	 */
    public $widgets = array();

	/**
     * PHP5 constructor.
     *
     * @since 4.3.0
     */
	public function __construct() {


        if(get_option('abcblogs_disable_widgets_master')=="true")
            return;

		add_action( 'widgets_init', array( $this, '_register_widgets' ), 2 );

       // add_action( 'widgets_init', array( $this, '_unregister_widget' ),99,1);


	}



     /**
      * Elimina todos los widgets salvo los de ABC
      */
     public function _unregister_widget( ){

         foreach( $GLOBALS['wp_widget_factory']->widgets as $widget_key=>$widget_original_value){
             if(strpos($widget_original_value->id_base,"guiarestaurantes_")===false)
             {
                 unset($this->widgets[$widget_key]);
                 unregister_widget($widget_key);
             }
         }


    }









	public function _register_widgets() {

		global $wp_registered_widgets,$wp_widget_factory;

        //Redefinos los widgets con clave 'global'
        $this->widgets=$wp_widget_factory->widgets;


            //Limpiamos todos los widgets menos lode abc

            foreach( $this->widgets as $widget_key=>$widget_original_value){
                if(strpos($widget_original_value->id_base,"guiarestaurantes_")===false)
                {
                    unset($this->widgets[$widget_key]);
                    unregister_widget($widget_key);
                }
            }

            //Override original widgets
            $wp_widget_factory->widgets=$this->widgets;

            return;


	}
}
