<?php
class Guia_Blogs extends WP_Widget {

    function __construct() {
        parent::__construct(
           'guiarestaurantes_widget_blogs',
           "GR: Blogs",
           array (
               'description' =>'Listado entradas blogs',
               'amp_css'=>get_template_directory().'/assets/css/amp/wp-modulo-blogs-de.css',
           )
       );

    }

    function form( $instance ) {


?>

<h4>Ajustes</h4>
<hr />
<p>
    <label for="<?php echo $this->get_field_id('guiarestaurante_blogs_ids'); ?>">
        <?php _e('IDs de los blogs a mostrar (separados por coma):'); ?>
        <br />
        <input id="<?php echo $this->get_field_id('guiarestaurante_blogs_ids'); ?>" name="<?php echo $this->get_field_name('guiarestaurante_blogs_ids'); ?>" type="text" value="<?php echo esc_attr($instance['guiarestaurante_blogs_ids']); ?>" />
    </label>
</p>

<p>
    <label for="<?php echo $this->get_field_id('guiarestaurante_blogs_number'); ?>">
        <?php _e('Nº elementos:'); ?>
        <br />
        <input id="<?php echo $this->get_field_id('guiarestaurante_blogs_number'); ?>" name="<?php echo $this->get_field_name('guiarestaurante_blogs_number'); ?>" type="text" value="<?php echo esc_attr($instance['guiarestaurante_blogs_number']); ?>" />
    </label>
</p>

<p>
    <label for="<?php echo $this->get_field_id('guiarestaurante_blogs_single_blogs'); ?>">
        <?php _e('Blogs únicos:'); ?>
        <br />
        <input id="<?php echo $this->get_field_id('guiarestaurante_blogs_single_blogs'); ?>" name="<?php echo $this->get_field_name('guiarestaurante_blogs_single_blogs'); ?>" type="checkbox" value="1" <?php echo (($instance['guiarestaurante_blogs_single_blogs'])?"checked":"") ?> " />
    </label>
</p>



<?php
    }
    function update( $new_instance, $old_instance ) {

		$instance = $old_instance;
        $instance['guiarestaurante_blogs_ids'] = $new_instance['guiarestaurante_blogs_ids'];
		$instance['guiarestaurante_blogs_number'] = $new_instance['guiarestaurante_blogs_number'];
        $instance['guiarestaurante_blogs_single_blogs'] = $new_instance['guiarestaurante_blogs_single_blogs'];
        return $instance;

    }


    function widget( $args, $instance ) {
        set_query_var('ipp',$instance['guiarestaurante_blogs_number']);
        set_query_var('blogs_ids',$instance['guiarestaurante_blogs_ids']);
        set_query_var('single_blogs',($instance['guiarestaurante_blogs_single_blogs'])?true:false);
        guiarestaurantes_get_template_part("common/modulo","blogs");
    }


    public static function register()
    {
        register_widget( __CLASS__ );
    }
}