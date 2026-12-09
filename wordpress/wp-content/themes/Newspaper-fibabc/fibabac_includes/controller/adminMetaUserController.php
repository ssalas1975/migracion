<?php
/**
 * Utilidad obtenida de:
 * https://gist.github.com/magnific0/29c32c7dabc89ab9cae5
 *
 * Se ha customizado para tener campos de solo lectura.
 * Cuenta con otra opcion para añadir columnas a la vista de usuario
 */


/**
 * Definicion de los campos que vamos a mostrar
 * @return array
 */
function mysite_custom_define()
{
    $custom_meta_fields = array(
        'telefono' => array('Telefono', false),
        'nacionalidad' => array('Nacionalidad', false),
        'direccion' => array('Direccion', false),
        'localidad' => array('Localidad', false),
        'provincia' => array('Provincia', false),
        'codpostal' => array('Código postal', false),
        'pais' => array('Pais', false),
        'categoria' => array('Categoría', true)
    );

    return $custom_meta_fields;
}

/**
 * Muestra el contenido de las columnas
 * @param $user
 */
function mysite_show_extra_profile_fields($user)
{
    print('<h3>Informacion extra del usuario</h3>');

    print('<table class="form-table">');

    $meta_number        = 0;
    $custom_meta_fields = mysite_custom_define();
    $readonly           = '';
    foreach ($custom_meta_fields as $meta_field_name => $meta_attrs) {
        if (isset($meta_attrs[1]) && $meta_attrs[1] === true) {
            $readonly = 'readonly';
        }
        $meta_number++;
        print('<tr>');
        print('<th><label for="' . $meta_field_name . '">' . $meta_attrs[0] . '</label></th>');
        print('<td>');
        print('<input type="text" name="' . $meta_field_name . '" id="' . $meta_field_name . '" value="' . esc_attr(get_the_author_meta($meta_field_name, $user->ID)) . '" class="regular-text" ' . $readonly . '/><br />');
        print('<span class="description"></span>');
        print('</td>');
        print('</tr>');
    }
    print('</table>');
}

/**
 * Edicion de los campos
 * @param $user_id
 * @return bool
 */
function mysite_save_extra_profile_fields($user_id)
{
    if (!current_user_can('edit_user', $user_id)) {
        return false;
    }

    $meta_number        = 0;
    $custom_meta_fields = mysite_custom_define();
    foreach ($custom_meta_fields as $meta_field_name => $meta_attrs) {
        $meta_number++;
        update_user_meta($user_id, $meta_field_name, $_POST[$meta_field_name]);
    }
}

/** todos los hooks */
add_action('show_user_profile', 'mysite_show_extra_profile_fields');
add_action('edit_user_profile', 'mysite_show_extra_profile_fields');
add_action('personal_options_update', 'mysite_save_extra_profile_fields');
add_action('edit_user_profile_update', 'mysite_save_extra_profile_fields');

