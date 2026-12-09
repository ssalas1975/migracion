<?php

/**
 * Validacion de titulo existente
 * @param WPCF7_Validation $result
 * @param $tag
 * @return WPCF7_Validation
 */
function cf7_inscripcion_titulo_exists_validation(WPCF7_Validation $result, $tag)
{
    ChromePhp::log('Validate Text');
    ChromePhp::log('Tags');
    ChromePhp::log($tag);
    ChromePhp::log('Result');
    ChromePhp::log($result);

    $name  = $tag['name'];
    $value = $_POST[$name];

    if ($name == 'ctitulo') {

        $posts = get_posts_ids_by_title($value,'cortometrajes');
        ChromePhp::log('Titulos encontrados: '. count($posts));
        if(count($posts) > 0) {
            $result->invalidate($name, 'El titulo del cortometraje ya ha sido utilizado');
        }
    }
    return $result;
}

//add_filter('wpcf7_validate_text*', 'cf7_inscripcion_titulo_exists_validation', 10, 2);