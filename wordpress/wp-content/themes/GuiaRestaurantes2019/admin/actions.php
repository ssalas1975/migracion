<?php


add_action('init',function(){
    add_action( 'admin_enqueue_scripts', function($hook){
        if($hook != 'options-general.php' && $hook != 'site-new.php' && $hook != 'widgets.php') {
            return;
        }
        wp_enqueue_media();
    }
    );
}
);

function guiarestaurantes_settings_register_fields()
{
    register_setting('general', 'guiarestaurantes_stats_url', 'esc_attr');
    add_settings_field('guiarestaurantes_stats_url', '<label for="guiarestaurantes_stats_url">Stats URL</label>' , 'guiarestaurantes_stats_html', 'general');

    register_setting('general', 'guiarestaurantes_krammer_url', 'esc_attr');
    add_settings_field('guiarestaurantes_krammer_url', '<label for="guiarestaurantes_krammer_url">Krammer URL</label>' , 'guiarestaurantes_krammer_html', 'general');


    register_setting('general', 'guiarestaurantes_blog_image');
    add_settings_field('guiarestaurantes_blog_image', '<label for="guiarestaurantes_blog_image">Imagen blog: Imagen</label>' , 'abcblogs_blog_image_settings_html', 'general');

    register_setting('general', 'guiarestaurantes_use_gmaps', 'esc_attr');
    add_settings_field('guiarestaurantes_use_gmaps', '<label for="guiarestaurantes_use_gmaps">Usar GMAPS API</label>' , 'guiarestaurantes_use_gmaps_html', 'general');

    register_setting('general', 'guiarestaurantes_gmaps_key', 'esc_attr');
    add_settings_field('guiarestaurantes_gmaps_key', '<label for="guiarestaurantes_gmaps_key">GMAPS API KEY</label>' , 'guiarestaurantes_gmaps_key_html', 'general');



}
add_filter('admin_init', 'guiarestaurantes_settings_register_fields');

function guiarestaurantes_stats_html()
{
    $value = get_option( 'guiarestaurantes_stats_url', '' );
    echo '<input type="text" id="guiarestaurantes_stats_url" name="guiarestaurantes_stats_url" required value="'.$value.'" />';

}

function guiarestaurantes_krammer_html()
{
    $value = get_option( 'guiarestaurantes_krammer_url', '' );
    echo '<input type="text" id="guiarestaurantes_krammer_url" name="guiarestaurantes_krammer_url" required value="'.$value.'" />';

}


function guiarestaurantes_gmaps_key_html()
{
    $value = get_option( 'guiarestaurantes_gmaps_key', '' );
    echo '<input type="text" id="guiarestaurantes_gmaps_key" name="guiarestaurantes_gmaps_key" value="'.$value.'" />';

}

function guiarestaurantes_use_gmaps_html()
{
    $value = get_option( 'guiarestaurantes_use_gmaps', '' );
    echo '<input type="checkbox" id="guiarestaurantes_use_gmaps" name="guiarestaurantes_use_gmaps" value="true" '.(($value=="true")?"checked":"").' />';

}



function abcblogs_blog_image_settings_html()
{
    $value = get_option( 'guiarestaurantes_blog_image');
    $src='';
    if ( !empty( $value ) ) {
        $image_attributes = wp_get_attachment_image_src( $value );
        $src = $image_attributes[0];
    } else {

    }


?>

<table class="form-table">
    <tr>

        <td>
            <fieldset>
                <?php echo '
                <div class="upload">
                    <img data-src="" src="'.$src.'" width="300" height="" />
                    <div>
                        <input type="hidden" name="guiarestaurantes_blog_image" id="guiarestaurantes_blog_image" value="' . $value . '" />
                        <button type="submit" class="upload_image_button button">Subir</button>
                        <button type="submit" class="remove_image_button button">&times;</button>
                    </div>
                </div>
                ';?>
            </fieldset>

        </td>
    </tr>
</table>
<script>

   jQuery('.upload_image_button').click(function() {
    var send_attachment_bkp = wp.media.editor.send.attachment;
    var button = jQuery(this);
            wp.media.editor.send.attachment = function (props, attachment) {
                    jQuery(button).parent().prev().attr('src', attachment.url);
                    jQuery(button).prev().val(attachment.id);
                wp.media.editor.send.attachment = send_attachment_bkp;
            };
    wp.media.editor.open(button);
    return false;
    });

        // The "Remove" button (remove the value from input type='hidden')
    jQuery('.remove_image_button').click(function() {
    var answer = confirm('Seguro?');
    if (answer == true) {
        var src = jQuery(this).parent().prev().attr('data-src');
            jQuery(this).parent().prev().attr('src', src);
            jQuery(this).prev().prev().val('');
    }
    return false;
});

</script>
<?php
}

?>