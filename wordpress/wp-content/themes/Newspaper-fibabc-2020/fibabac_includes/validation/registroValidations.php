<?php

/**
 * Validacion de email existente
 * @param WPCF7_Validation $result
 * @param $tag
 * @return WPCF7_Validation
 */
function cf7_registro_email_validation(WPCF7_Validation $result, $tag)
{
    $name  = $tag['name'];
    $value = $_POST[$name];

    if ($name == 'reg-email') {
        if (email_exists($value) !== false) {
            $result->invalidate($name, 'El correo electrónico ya está en uso.');
        }
    }
    return $result;
}
add_filter('wpcf7_validate_email*', 'cf7_registro_email_validation', 10, 2);


/**
 * Validacion de longitud mínima de contraseña
 * @param WPCF7_Validation $result
 * @param $tag
 * @return WPCF7_Validation
 */
function cf7_registro_passwd_min_lenght_validation(WPCF7_Validation $result, $tag)
{
    $name  = $tag['name'];
    $value = $_POST[$name];

    if ($name == 'reg-passwd') {
        if (strlen($value) < 6) {
            $result->invalidate($name, 'La contraseña debe tener al menos 6 caracteres');

        }
    }
    return $result;
}
add_filter('wpcf7_validate_text*', 'cf7_registro_passwd_min_lenght_validation', 10, 2);


/**
 * Validacion de igualdad de contraseñas
 * @param WPCF7_Validation $result
 * @param $tag
 * @return WPCF7_Validation
 */
function cf7_registro_passwd_equal_validation(WPCF7_Validation $result, $tag)
{
    $name  = $tag['name'];
    $value = $_POST[$name];

    if ($name == 'reg-passwdr') {
        if ($value !== $_POST['reg-passwd']) {
            $result->invalidate($name, 'Las contraseñas no coinciden');
        }
    }
    return $result;
}
add_filter('wpcf7_validate_text*', 'cf7_registro_passwd_equal_validation', 10, 2);