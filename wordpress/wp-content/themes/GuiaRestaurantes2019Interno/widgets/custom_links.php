<?php
class Guia_Custom_Links extends WP_Widget {

    function __construct() {
        parent::__construct(
           'guiarestaurantes_widget_links',
           "GR: Enlaces",
           array (
               'description' =>'Enlaces a urls personalizadas',
               'amp_css'=>get_template_directory().'/assets/css/amp/wp-modulo-blogs-de.css',
           )
       );

    }

    function form( $instance ) {


?>
<style>
    ul.guiarestaurante_custom_ul_links li {
        width: calc(100% - 8px);
        border: solid 1px #ddd;
        padding: 4px;
        background: #afe42e96;
        color: #404040;
    }

        ul.guiarestaurante_custom_ul_links li a {
            float: right;
            color: #c11717;
        }

    .links_form label {
        font-weight: bold;
    }

        .links_form label input {
            width: 100%;
            font-weight: normal;
        }
</style>
<div class="links_form">
    <h4>Titulo widget</h4>
    <hr />
    <p>
        <label for="<?php echo $this->get_field_id('guiarestaurante_custom_links_title'); ?>">
            <input id="<?php echo $this->get_field_id('guiarestaurante_custom_links_title'); ?>" name="<?php echo $this->get_field_name('guiarestaurante_custom_links_title'); ?>" type="text" value="<?php echo esc_attr($instance['guiarestaurante_custom_links_title']); ?>" />
        </label>
    </p>


    <h4>Añadir enlace</h4>
    <hr />
    <p>
        <label for="<?php echo $this->get_field_id('guiarestaurante_custom_link_title'); ?>">
            <?php _e('Titular:'); ?>
            <input id="<?php echo $this->get_field_id('guiarestaurante_custom_link_title'); ?>" name="<?php echo $this->get_field_name('guiarestaurante_custom_link_title'); ?>" type="text" value="<?php echo esc_attr($instance['guiarestaurante_custom_link_title']); ?>" />
        </label>
    </p>

    <p>
        <label for="<?php echo $this->get_field_id('guiarestaurante_custom_link_url'); ?>">
            <?php _e('Enlace:'); ?>
            <input id="<?php echo $this->get_field_id('guiarestaurante_custom_link_url'); ?>" name="<?php echo $this->get_field_name('guiarestaurante_custom_link_url'); ?>" type="text" value="<?php echo esc_attr($instance['guiarestaurante_custom_link_url']); ?>" />
        </label>
    </p>

    <p>
        <label for="<?php echo $this->get_field_id('guiarestaurante_custom_link_img_url'); ?>">
            <?php _e('Imagen:'); ?>
            <input id="<?php echo $this->get_field_id('guiarestaurante_custom_link_img_url'); ?>" name="<?php echo $this->get_field_name('guiarestaurante_custom_link_img_url'); ?>" type="text" value="<?php echo esc_attr($instance['guiarestaurante_custom_link_img_url']); ?>" />
        </label>
    </p>
</div>

<h4>Enlaces actuales</h4>
<hr />
<ul class="guiarestaurante_custom_ul_links" id="<?php echo $this->get_field_id('guiarestaurante_custom_ul_links'); ?>">
    <?php
        $index=0;
        foreach( $instance['guiarestaurante_custom_list_links'] as $link){
            echo '<li class="current_link"  data-title="'.$link['title'].'" data-url="'.$link['url'].'" data-image="'.$link['image'].'" >'.$link['title'].'<a class="remove_id_link"  href="javascript:void(0)">Borrar</a></li>';
            $index++;
        }
    ?>
</ul>

<input id="<?php echo $this->get_field_id('guiarestaurante_custom_list_links'); ?>" name="<?php echo $this->get_field_name('guiarestaurante_custom_list_links'); ?>" type="hidden" value="<?php echo esc_attr(json_encode($instance['guiarestaurante_custom_list_links'])); ?>" />



<script>

    jQuery(document).ready( function($) {
        $('#<?php echo $this->get_field_id('guiarestaurante_custom_ul_links'); ?>').sortable({
         stop: function( event, ui ) {
          update_list_links();
        }});
    });

    jQuery(".remove_id_link").click(function(){
        jQuery(this).parent().remove();
        update_list_links();
    });

    function update_list_links(){
        var lis=jQuery("li","#<?php echo $this->get_field_id('guiarestaurante_custom_ul_links'); ?>");
        var lists_ar=[];
         jQuery(lis).each(function(i,val){
           var l={};
            l.url=jQuery(val).data('url');
            l.title=jQuery(val).data('title');
            l.image=jQuery(val).data('image');
            lists_ar.push(l);
        });

        lists_ar=JSON.stringify(lists_ar);
        jQuery("#<?php echo $this->get_field_id('guiarestaurante_custom_list_links'); ?>").val(lists_ar);
    }

    jQuery(document).on('click', '#<?php echo $this->get_field_id('guiarestaurante_custom_link_btn'); ?>', function (e) {

        update_list_links();
        var data=jQuery(this).closest("form").serialize();
        data+='&action=save-widget';
        data+='&savewidgets='+jQuery("#_wpnonce_widgets").val();
        var linkurl = jQuery("#<?php echo $this->get_field_id('guiarestaurante_custom_link_url'); ?>").val();
        var title = jQuery("#<?php echo $this->get_field_id('guiarestaurante_custom_link_title'); ?>").val();
        var img = jQuery("#<?php echo $this->get_field_id('guiarestaurante_custom_link_img_url'); ?>").val();
        jQuery.ajax({
            url: 'admin-ajax.php', // acf stored value
            data: data,
            type: 'POST',
            dataType: 'text',
            success: function (html) {
                console.log(html);
            }
        });
    });


   jQuery('#<?php echo $this->get_field_id('guiarestaurante_custom_link_img_url'); ?>').click(function() {
    var send_attachment_bkp = wp.media.editor.send.attachment;
    var button = jQuery(this);
            wp.media.editor.send.attachment = function (props, attachment) { 
                jQuery(button).val(attachment.id);
            };
    wp.media.editor.open(button);
    return false;
    });


</script>


<?php
    }
    function update( $new_instance, $old_instance ) {

        $instance = $old_instance;
        $instance["guiarestaurante_custom_links_title"]= $new_instance["guiarestaurante_custom_links_title"];
        //Borrado y ordenación
        if($new_instance['guiarestaurante_custom_list_links']){
            $arr=json_decode($new_instance['guiarestaurante_custom_list_links'],true);
            if(is_array($arr)){
                $instance['guiarestaurante_custom_list_links']=$arr;
            }
        }

        if($new_instance['guiarestaurante_custom_link_url'] && $new_instance['guiarestaurante_custom_link_title'])
        {

            $new_link['url']=$new_instance['guiarestaurante_custom_link_url'];
            $new_link['title']=$new_instance['guiarestaurante_custom_link_title'];
            $new_link['image']=$new_instance['guiarestaurante_custom_link_img_url'];

            $all_links=$instance['guiarestaurante_custom_list_links'];
            if(!$all_links)
                $all_links=[];
            array_push($all_links,$new_link);

            $instance['guiarestaurante_custom_list_links']=$all_links;
        }

        return $instance;

    }


    function widget( $args, $instance ) {
        set_query_var('widget_title',$instance['guiarestaurante_custom_links_title']);
        set_query_var('links',$instance['guiarestaurante_custom_list_links']);
        guiarestaurantes_get_template_part("common/custom","links");
    }


    public static function register()
    {
        register_widget( __CLASS__ );
    }
}