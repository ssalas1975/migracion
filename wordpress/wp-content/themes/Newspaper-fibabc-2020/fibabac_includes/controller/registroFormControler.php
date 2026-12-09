<?php

/**
 * Action de envio ContactForm para registro de usuario
 *
 * @param WPCF7_ContactForm $cfdata
 */
function form_action_registro(WPCF7_ContactForm $cfdata)
{
    if ($cfdata->title() === 'registro') {

        // habilitamos el envio de email
        $wpcf7            = WPCF7_ContactForm::get_current();
        $wpcf7->skip_mail = false;

        // obtenemos los datos del form
        $submission = WPCF7_Submission::get_instance();

        $formData   = $submission->get_posted_data();
        ChromePhp::log($formData);

        /**
         * array(20) {
        ["_wpcf7"]=> string(3) "338"
        ["_wpcf7_version"]=> string(3) "4.1"
        ["_wpcf7_locale"]=> string(5) "es_ES"
        ["_wpcf7_unit_tag"]=> string(18) "wpcf7-f338-p328-o1"
        ["_wpnonce"]=> string(10) "8f2ae088a0"
        ["reg-nombre"]=> string(4) "Pepe"
        ["reg-apellidos"]=> string(15) "García Sorolla"
        ["reg-nacionalidad"]=> string(9) "Española"
        ["reg-telefono"]=> string(9) "666112233"
        ["reg-direccion"]=> string(13) "Calle Ejemplo"
        ["reg-localidad"]=> string(6) "Cádiz"
        ["reg-provincia"]=> string(8) "Sanlucar"
        ["reg-codpostal"]=> string(5) "11540"
        ["reg-pais"]=> string(6) "Espana"
        ["reg-email"]=> string(23) "pruebasfibabc@gmail.com"
        ["reg-passwd"]=> string(6) "123456"
        ["reg-passwdr"]=> string(6) "123456"
        ["reg-categoria"]=> string(13) "cortometrajes"
        ["reg-condiciones"]=> array(1) {
            [0]=> string(114) "Al crear tu cuenta, aceptas la política de privacidad y la política de cookies de Vocento y las bases de FIBABC."
        }
        ["_wpcf7_is_ajax_call"]=> string(1) "1"
        }

         */

        // Componemos username
        $nombre       = trim($formData['reg-nombre']);
        $apellidos    = trim($formData['reg-apellidos']);
        $apellidosExp = explode(' ', $apellidos);
        $username     = strtolower($nombre) . '.' . strtolower($apellidosExp[0]);

        // Le sumamos un numero al username si existe
        $usernameTocheck = $username;
        $sufix           = 1;
        while (username_exists($usernameTocheck)) {
            $usernameTocheck = $username . $sufix++;
        }
        $username = $usernameTocheck;

        // Componemos los datos basicos de usuario
        $userdata = array(
            'user_login' => $username,
            'user_pass' => $formData['reg-passwd'],
            'user_email' => $formData['reg-email'],
            'nickname' => strtolower($nombre),
            'display_name' => $nombre,
            'first_name' => $nombre,
            'last_name' => $apellidos,
            'role' => 'subscriber'
        );

        // Insertamos usuario
        $userId = wp_insert_user($userdata);

        // Si el usuario se ha insertado correctemante, añadimos metas logamos y redirigimos
        $user = get_user_by('id', $userId);
        if ($user) {
            // Añadimos user metas
            add_user_meta( $userId, 'nacionalidad', $formData['reg-nacionalidad'],true);
            add_user_meta( $userId, 'telefono', $formData['reg-telefono'],true);
            add_user_meta( $userId, 'direccion', $formData['reg-direccion'],true);
            add_user_meta( $userId, 'localidad', $formData['reg-localidad'],true);
            add_user_meta( $userId, 'provincia', $formData['reg-provincia'],true);
            add_user_meta( $userId, 'codpostal', $formData['reg-codpostal'],true);
            add_user_meta( $userId, 'pais', $formData['reg-pais'],true);
            add_user_meta( $userId, 'password_hash', sha1(NONCE_SALT . $formData['reg-passwd']),true);
            add_user_meta( $userId, 'categoria', $formData['reg-categoria'],true);

            // dejamos al usuario logado
            wp_set_current_user($userId, $user->user_login);
            wp_set_auth_cookie($userId);
            do_action('wp_login', $user->user_login);

            // vemos donde hay que redirigir dependiendo del select
            $redirectPath = '/';
            if ($formData['reg-categoria'] === 'cortometrajes') {
                $redirectPath = '/inscripcion-cortometraje';
            } elseif ($formData['reg-categoria'] === 'icortos') {
                $redirectPath = '/inscripcion-icorto';
            } elseif ($formData['reg-categoria'] === '60segs') {
                $redirectPath = '/inscripcion-60segs';
            }

            add_filter('wpcf7_display_message', 'filter_wpcf7_display_message', 10, 2);

            // redirigimos via ajax
            $wpcf7->set_properties( array(
                'additional_settings' => "on_sent_ok: \"$('.wpcf7-form.sent p').hide();location.replace('".$redirectPath."');\"",
            ) );
        }
    }
}
add_action('wpcf7_before_send_mail', 'form_action_registro', 2);