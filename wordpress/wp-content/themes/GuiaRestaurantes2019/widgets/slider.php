<?php
class Guia_Slider extends WP_Widget {

    function __construct() {
        parent::__construct(
           'guiarestaurantes_widget_slider',
           "GR: Taxonomia slider",
           array (
               'description' =>'Slider de criticas por taxonomia',
               'amp_css'=>get_template_directory().'/assets/css/amp/wp-modulo-blogs-de.css',
           )
       );

    }

    function form( $instance ) {


?>

<h4>Ajustes</h4>
<hr />
<p>
    <label for="<?php echo $this->get_field_id('guiarestaurante_tax_root'); ?>">
        <?php _e('Taxonomia'); ?>
        <br />
        <select style="width:100%" name="<?php echo $this->get_field_name('guiarestaurante_tax_root'); ?>" id="<?php echo $this->get_field_id('guiarestaurante_tax_root'); ?>" class="tax_root" data-number="<?php echo $this->number?>">
            <?php
        foreach(get_taxonomies() as $tax)
        {
            $selected="";
            if($tax==$instance['guiarestaurante_tax_root'])
                $selected="selected";
            echo "<option ".$selected." value='".$tax."'>".$tax."</option>";
        }
            ?>
        </select>
    </label>

</p>

<p>
    <label for="<?php echo $this->get_field_id('guiarestaurante_tax_child'); ?>">
        <?php _e('Valor'); ?>
        <br />
        <select style="width:100%" name="<?php echo $this->get_field_name('guiarestaurante_tax_child'); ?>" id="<?php echo $this->get_field_id('guiarestaurante_tax_child'); ?>">

            <?php

        $parent_tax=$instance['guiarestaurante_tax_root'];
        if(!$parent_tax)
        {
            $alltax=get_taxonomies();
            $parent_tax=reset($alltax);
        }

        foreach(get_terms($parent_tax,array( 'hide_empty' => false)) as $tax_child)
        {
            $selected="";
            if($tax_child->term_id==$instance['guiarestaurante_tax_child'])
                $selected="selected";
            echo "<option ".$selected." value='".$tax_child->term_id."'>".$tax_child->name."</option>";
        }
            ?>
        </select>
    </label>

</p>
<p>
    <label for="<?php echo $this->get_field_id('guiarestaurante_tax_number'); ?>">
        <?php _e('Nº elementos:'); ?><br />
        <input id="<?php echo $this->get_field_id('guiarestaurante_tax_number'); ?>" name="<?php echo $this->get_field_name('guiarestaurante_tax_number'); ?>" type="text" value="<?php echo esc_attr($instance['guiarestaurante_tax_number']); ?>" />
    </label>
</p>

<script>

    jQuery(document).on('change', '.tax_root', function (e) {
            var number=jQuery(this).data("number");
      
            jQuery.ajax({
            url: 'admin-ajax.php', // acf stored value
            data: {
                action: 'load_child_tax',
                tax_parent: this.value
            },
            type: 'GET',
            dataType: 'text',
                success: function (html) {
                    console.log(html);
                    jQuery("#widget-guiarestaurantes_widget_slider-"+number+"-guiarestaurante_tax_child").html(html);
            }
        });
    });


</script>
<?php
    }
    function update( $new_instance, $old_instance ) {

		$instance = $old_instance;
		$instance['guiarestaurante_tax_root'] = $new_instance['guiarestaurante_tax_root'];
        $instance['guiarestaurante_tax_child'] = $new_instance['guiarestaurante_tax_child'];
		$instance['guiarestaurante_tax_number'] = $new_instance['guiarestaurante_tax_number'];
        return $instance;

    }


    function widget( $args, $instance ) {
        guiarestaurantes_render_tax_slider($instance['guiarestaurante_tax_child'],$instance['guiarestaurante_tax_root'],$instance['guiarestaurante_tax_number']);
    }


    public static function register()
    {
        register_widget( __CLASS__ );
    }
}