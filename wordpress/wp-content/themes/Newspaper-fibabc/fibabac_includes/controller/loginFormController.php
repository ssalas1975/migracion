<?php

/**
 * Action de envio ContactForm para login de usuario
 *
 * @param WPCF7_ContactForm $cfdata
 * @return array
 */
function form_action_login(WPCF7_ContactForm $cfdata)
{

    if ($cfdata->title() === 'login') {

        // deshabilitamos el envio de email
        $wpcf7            = WPCF7_ContactForm::get_current();
        $wpcf7->skip_mail = true;


        // obtenemos los datos del form
        $submission = WPCF7_Submission::get_instance();
        $formData   = $submission->get_posted_data();

        ChromePhp::log('formdata',$formData);

        // Si encontramos al usuario de nuevo, logamos y redirigimos
        $wpUser = get_user_by('email', $formData['log-email']);
        if ($wpUser instanceof WP_User) {

            ChromePhp::log('Usuario encontrado id: '. $wpUser->ID);

            // dejamos al usuario logado
            wp_set_current_user($wpUser->ID, $wpUser->user_login);
            wp_set_auth_cookie($wpUser->ID);
            do_action('wp_login', $wpUser->user_login);

            // vemos donde hay que redirigir dependiendo del select
            $redirectPath = '/';
            if ($formData['log-categoria'] === 'cortometrajes') {
                $redirectPath = '/inscripcion-cortometraje';
            } elseif ($formData['log-categoria'] === 'icortos') {
                $redirectPath = '/inscripcion-icorto';
            } elseif ($formData['reg-categoria'] === '60segs') {
                $redirectPath = '/inscripcion-60segs';
            }

            add_filter('wpcf7_display_message', 'filter_wpcf7_display_message', 10, 2);

            // redirigimos via ajax
            $wpcf7->set_properties(array(
                'additional_settings' => "on_sent_ok: \"location.replace('" . $redirectPath . "');$('.wpcf7-response-output').hide();$('.wpcf7-form.sent p').hide();\"",
            ));

            ChromePhp::info('Redirigimos a '. $redirectPath);

            return array();
        }

        // Si no conseguimos el usuario, redirigimos al login de nuevo
        $wpcf7->set_properties(array(
            'additional_settings' => "on_sent_ok: \"location.replace('/login');$('.wpcf7-response-output').hide();$('.wpcf7-form.sent p').hide();\"",
        ));

        ChromePhp::info('Redirigimos a login');

        return array();
    }
}

add_action('wpcf7_before_send_mail', 'form_action_login', 1);