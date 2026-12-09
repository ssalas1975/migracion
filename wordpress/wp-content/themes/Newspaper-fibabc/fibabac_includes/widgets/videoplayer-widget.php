<?php
/**
 * Widget_Videoplayer - WP_Widget
 * User: Alejandro Fernández González
 * Date: 10/08/20
 * Time: 12:31
 */

class Widget_Videoplayer extends WP_Widget {

    /**
     * Constructor del Widget
     */
    public function __construct()
    {
        //Establecemos la info general del widget
        parent::__construct(
            'widget_videoplayer',
            __('Widget Videoplayer', 'widget_videoplayer_wp'),
            array('description' => __( 'Widget Videoplayer', 'widget_videoplayer_wp' ))
        );
    }

    /**
     * Backend del Widget -(generar form de configuración)
     */
    public function form( $instance ) {

        //Obtenemos la propiedades del widget para generar el <form> de configuración del widget en el backend
        if ( isset( $instance[ 'brightcove_id' ] ) ) {
            $bcId = $instance[ 'brightcove_id' ];
        }
        else {
            $bcId = __( 'Brightcove Id (IMPORTANTE: No debe estar en blanco)', 'widget_videoplayer_wp' );
        }
        if ( isset( $instance[ 'poster' ] ) ) {
            $bcPoster = $instance[ 'poster' ];
        }
        else {
            $bcPoster = __( 'Poster (IMPORTANTE: No debe estar en blanco)', 'widget_videoplayer_wp' );
        }
        ?>
        <p>
            <label for="<?php echo $this->get_field_id( 'brightcove_id' ); ?>"><?php _e( 'Brightcove Id (IMPORTANTE: No debe estar en blanco)'); ?></label>
            <input class="widefat" id="<?php echo $this->get_field_id( 'brightcove_id' ); ?>"
                   name="<?php echo $this->get_field_name( 'brightcove_id' ); ?>"
                   type="text"
                   value="<?php echo esc_attr( $bcId ); ?>"
            />
        </p>
        <p>
            <label for="<?php echo $this->get_field_id( 'poster' ); ?>"><?php _e( 'Poster (IMPORTANTE: No debe estar en blanco)'); ?></label>
            <input class="widefat" id="<?php echo $this->get_field_id( 'poster' ); ?>"
                   name="<?php echo $this->get_field_name( 'poster' ); ?>"
                   type="text"
                   value="<?php echo esc_attr( $bcPoster ); ?>"
            />
        </p>
        <?php
    } //cierre de function form


    /**
     * Backend del Widget - Guardar la configuración del widget
     */
    public function update( $new_instance, $old_instance ) {
        //Actualizamos los datos del widget (desde el backend)
        $instance = array();
        $instance['brightcove_id'] = ( ! empty( $new_instance['brightcove_id'] ) ) ? strip_tags( $new_instance['brightcove_id'] ) : '';
        $instance['poster'] = ( ! empty( $new_instance['poster'] ) ) ? strip_tags( $new_instance['poster'] ) : '';
        return $instance;
    }


    /**
     * Frontend del Widget - Mostrar los datos en el frontal a partir de la configuración establecida en backend
     */
    public function widget($args, $instance)
    {
        //Init de las propiedades necesarias para el widget (brightcove_id)
        $bcIdWidget = (!empty($instance['brightcove_id'])) ? strip_tags($instance['brightcove_id']) : '';
        $poster = (!empty($instance['poster'])) ? strip_tags($instance['poster']) : '';

        $showEnv = get_option( 'show_environment', '');
        if($showEnv == 'PRO'){
            $dataVocVPAccount = 'abc';
        }else{
            $dataVocVPAccount = 'dts';
        }

        $imagen = '<img src="' . $poster . '" width="600" height="300" />';
        // $botonplay = '<span class="boton-video"><span class="icono"><svg viewBox="0 0 24 24"><path d="M8,5.14V19.14L19,12.14L8,5.14Z"></path></svg></span></span>';

        $botonplay = '';

        // data-voc-video-player-playerid="Bki6qnWf"
        $widgetVocentoOutput = '
            <div class="video-player"
                 data-voc-video-player
                 data-voc-video-player-playerid="default"
                 data-voc-video-player-accountname="'.$dataVocVPAccount.'"
                 data-voc-video-player-source="brightcove"
                 data-voc-video-player-bumperid="6087069093001"
                 data-voc-video-player-videoid="'.$bcIdWidget.'"
                 data-voc-video-player-autoplay="true"
                 data-voc-video-player-muted="true"
                 data-voc-video-player-poster="'.$poster.'" 
            >
                    '.$imagen.'
            </div>';
        echo $widgetVocentoOutput;
    } //cierre de function widget
} //cierre de la clase
?>