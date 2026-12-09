<?php
class Guia_MasValorado extends WP_Widget {

    function __construct() {
        parent::__construct(
           'guiarestaurantes_widget_masvalorado',
           "GR: Más valorado",
           array (
               'description' =>'Listado más valorado',
               'amp_css'=>get_template_directory().'/assets/css/amp/wp-modulo-blogs-de.css',
           )
       );

    }

    function form( $instance ) {


?>

<h4>Ajustes</h4>
<hr />
<p>
    <label for="<?php echo $this->get_field_id('guiarestaurante_mval_number'); ?>">
        <?php _e('Nº elementos:'); ?><br />
        <input id="<?php echo $this->get_field_id('guiarestaurante_mval_number'); ?>" name="<?php echo $this->get_field_name('guiarestaurante_mval_number'); ?>" type="text" value="<?php echo esc_attr($instance['guiarestaurante_mval_number']); ?>" />
    </label>
</p>

<?php
    }
    function update( $new_instance, $old_instance ) {

		$instance = $old_instance;

		$instance['guiarestaurante_mval_number'] = $new_instance['guiarestaurante_mval_number'];
        return $instance;

    }


    function widget( $args, $instance ) {
        set_query_var('ipp',$instance['guiarestaurante_mval_number']);
        guiarestaurantes_get_template_part("common/mas","valorado");
    }


    public static function register()
    {
        register_widget( __CLASS__ );
    }
}