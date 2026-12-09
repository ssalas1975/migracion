<?php

function parse_query_arg($key, $sanitize_function = 'sanitize_text_field') {
    if(false === isset($_GET[$key]) || empty($_GET[$key])) {
        return null;
    }

    $value = $_GET[$key];

    if(false === is_array($value)) {
        return call_user_func($sanitize_function, $value);
    }

    array_walk($value, function(&$item, $key) use ($sanitize_function) {
        $item = call_user_func($sanitize_function, $item);
    });

    return $value;
}

/**
 * Esta funcion sustituye la normal de cf7 para parsear su contenido
 * y alterar los campos especificos de contraseña
 * es flexible y se puede adaptar para más alteraciones de campos especiales.
 *
 * @param $atts
 * @param null $content
 * @return mixed|string
 */
function cfp($atts, $content = null) {
    $id = $title = $pwd = null;
    // parseamos el nuevo shortcode
    extract(shortcode_atts(array( "id" => "", "title" => "", "pwd" => "" ), $atts));
    if(empty($id) || empty($title)) return "";
    // obtenemos el html del shortcode de cf7 original
    $cf7 = do_shortcode('[contact-form-7 id="'. $id .'" title="' . $title . '"]');
    // parseamos el html y en los campos coincidentes hacemos un replace
    $pwd = explode(',', $pwd);
    foreach($pwd as $p) {
        $p = trim($p);
        $cf7 = preg_replace('/<input type="text" name="' . $p . '"/usi', '<input type="password" name="' . $p . '"', $cf7);
    }
    return $cf7;
}
add_shortcode('cfp', 'cfp');

/**
 * Altera el mensaje de formulario correcto/incorrecto
 * Lo invocamos justo antes de redireccionar
 * @param $message
 * @param $status
 * @return string
 */
function filter_wpcf7_display_message($message, $status)
{
    $message = 'Espere un momento.';
    return $message;
}

$all_post_types = get_post_types(array(), 'objects');
$fibabc_post_types = array('cortometrajes', 'icortos', '60seg');

/**
 * Devuelve el nombre de un post type dado su slug
 *
 * @param $post_type
 * @return string
 */
function get_post_type_print_name($post_type_slug) {
    global $all_post_types;

    /** @var WP_Post_Type $post_type */
    foreach($all_post_types as $post_type) {
        if($post_type->name === $post_type_slug) {
            if($post_type->name == 'cortometrajes'){
                echo '<!-- get_post_type_print_name 1 '.$post_type->name.'-->';
                $val = 'cortos';
            }elseif($post_type->name == 'i-cortos'){
                echo '<!-- get_post_type_print_name 2 '.$post_type->name.'-->';
                $val = 'i-cortos';
            }elseif($post_type->name == '-60seg'){
                echo '<!-- get_post_type_print_name 3 '.$post_type->name.'-->';
                $val = '60seg.';
            }else{
                echo '<!-- get_post_type_print_name 4 '.$post_type->name.'-->';
                $val = $post_type->label;
            }
            return $val;
            //return $post_type->label
        }
    }

    return $post_type_slug;
}

function get_director($post_id) {
    return get_post_meta($post_id, 'director', true);
}



