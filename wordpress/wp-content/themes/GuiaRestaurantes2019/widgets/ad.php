<?php
class Guia_Ads extends WP_Widget {

    function __construct() {
        parent::__construct(
           'guiarestaurantes_widget_ads',
           "GR: Publicidad",
           array (
               'description' =>'Muestra posicion de publicidad',
               'amp_required'=>true
           )

       );

    }

    function form( $instance ) {

?>

<h4>Ajustes</h4>
<hr />
<p>
    <label for="<?php echo $this->get_field_id('guiarestaurantes_widget_ad_name'); ?>">
        <?php _e('ID posicion:'); ?>
        <input id="<?php echo $this->get_field_id('guiarestaurantes_widget_ad_name'); ?>" name="<?php echo $this->get_field_name('guiarestaurantes_widget_ad_name'); ?>" type="text" value="<?php echo esc_attr($instance['guiarestaurantes_widget_ad_name']); ?>" />
    </label>
</p>
<?php
    }
    function update( $new_instance, $old_instance ) {

		$instance = $old_instance;
		$instance['guiarestaurantes_widget_ad_name'] = $new_instance['guiarestaurantes_widget_ad_name'];
        return $instance;

    }


    function widget( $args, $instance ) {
        if(guiarestaurantes_is_amp_endpoint() || (guiarestaurantes_get_device()=="mobile" && !is_home()))
        {
            return;
        }

        $pos_name=$instance['guiarestaurantes_widget_ad_name'];
?>
<aside class="robapaginas-ficha">
    <span class="publicidad">
        <span class="creatividad top" data-sticky-home="" data-voc-vam="" data-voc-vam-position="<?php echo $pos_name?>" data-voc-vam-outofpage="false"></span>
    </span>
</aside>
<?php
    }



    public static function register()
    {
        register_widget( __CLASS__ );
    }
}