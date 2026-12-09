<?php

/**
 * Validacion de email existente
 * @param WPCF7_Validation $result
 * @param $tag
 * @return WPCF7_Validation
 */
function cf7_login_email_pass_validation(WPCF7_Validation $result, $tag)
{

    $name  = $tag['name'];
    $value = $_POST[$name];

    if ($name == 'log-passwd') {
        $email = $_POST['log-email'];

        do{
            // Validamos que el mail exista
            if (email_exists($email) === false) {
                $result->invalidate($name, 'El correo electrónico y la contraseña son incorrectas.');
                break;
            }
            // Validamos que podamos obtener el usuario
            $wpUser = get_user_by('email',$email);
            if($wpUser === false ) {
                $result->invalidate($name, 'El correo electrónico y la contraseña son incorrectas.');
                break;
            }
            // Validamos el password
            $checkLogin = wp_check_password($value,$wpUser->data->user_pass,$wpUser->ID);
            if($checkLogin === false ) {
                $result->invalidate($name, 'El correo electrónico y la contraseña son incorrectas.');
                break;
            }

            //si ha pasado por las tres validaciones, lo dejamos pasar, lo engancha el hook
            return $result;

        }while(true);
    }
    return $result;
}
add_filter('wpcf7_validate_text*', 'cf7_login_email_pass_validation', 10, 2);