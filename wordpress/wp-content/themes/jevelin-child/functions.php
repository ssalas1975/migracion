<?php

/**
 * Theme functions file
 */

/**
 * Enqueue parent theme styles first
 * Replaces previous method using @import
 * <http://codex.wordpress.org/Child_Themes>
 */

add_action('wp_enqueue_scripts', 'jevelin_child_enqueue', 99);

function jevelin_child_enqueue()
{
    wp_enqueue_style('jevelin-child-style', get_stylesheet_directory_uri() . '/style.css');
    wp_enqueue_script('jevelin-child-scripts', get_stylesheet_directory_uri() . '/js/scripts.js');
}

/**
 * Add your custom functions below
 */


/**
 * Redirecciones de dominio
 */
add_filter('script_uri', 'Tajamar_replace_domain');
add_filter('stylesheet_uri', 'Tajamar_replace_domain');
add_filter('bloginfo_url', 'Tajamar_replace_domain');
add_filter('bloginfo', 'Tajamar_replace_domain');
add_filter('post_link', 'Tajamar_replace_domain');
add_filter('category_link', 'Tajamar_replace_domain');
add_filter('category_feed_link', 'Tajamar_replace_domain');
add_filter('wp_get_attachment_url', 'Tajamar_replace_domain');
add_filter('wp_get_attachment_thumb_url', 'Tajamar_replace_domain');
add_filter('post_comments_feed_link', 'Tajamar_replace_domain');
add_filter('author_link', 'Tajamar_replace_domain');
add_filter('author_feed_link', 'Tajamar_replace_domain');
add_filter('plugins_url', 'Tajamar_replace_domain');
add_filter('bloginfo_rss', 'Tajamar_replace_domain');
add_filter('home_url', 'Tajamar_replace_domain');
add_filter('script_loader_src', 'Tajamar_replace_domain');
add_filter('style_loader_src', 'Tajamar_replace_domain');
add_filter('stylesheet_directory_uri', 'Tajamar_replace_domain');
add_filter('site_url', 'Tajamar_replace_domain');
add_filter('template_directory_uri', 'Tajamar_replace_domain');
add_filter('esc_url', 'Tajamar_replace_domain');
add_filter('wp_calculate_image_srcset', 'return_false');
// add_filter('nav_menu_link_attributes', 'filter_function_name', 10, 3);

function Tajamar_replace_domain($content)
{
    if (!is_admin()) {
        $urlpars = parse_url($content);
        if (strpos($content, 'cursostajamar.abc.es') > 0) {

            return "https://www.abc.es/cursos-tajamar" . $urlpars["path"];
        }
        return $content;
    }
    return $content;
}


/**
 * Función para guardar usuarios y envio confirmación solicitudes
 */
function create_user_from_registration($cfdata)
{
    if (!isset($cfdata->posted_data) && class_exists('WPCF7_Submission')) {
        $submission = WPCF7_Submission::get_instance();
        if ($submission) {
            $formdata = $submission->get_posted_data();
        }
    } elseif (isset($cfdata->posted_data)) {
        $formdata = $cfdata->posted_data;
    }

    $userdata = array(
        'user_login' => '',
        'user_pass' => '',
        'user_email' => '',
        'nickname' => '',
        'display_name' => '',
        'first_name' => '',
        'last_name' => '',
        'role' => $cf7frr
    );

    $observaciones = "";
    $telefono = "";
    $mailContent = "";
    $solicitudInformacion = 0;
    $solicitudRegistro = 0;

    if ($formdata['your-option'][0] == "Solicitar información") {
        $userdata['first_name'] = $formdata["your-name"];
        $userdata['last_name'] = $formdata["your-apellidos"];
        $userdata['user_email'] = $formdata["your-email"];
        $userdata['user_login'] = $formdata["your-email"];
        $observaciones = $formdata["your-observaciones"];
        $solicitudInformacion = '1';
        $mailContent = '
	<head>
    <meta name="ROBOTS" content="NOINDEX, NOFOLLOW">
    <meta name="referrer" content="no-referrer">
    <meta name="viewport" content="width=device-width">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title>inscripcion</title>
    <style>
        @import url(http://fonts.googleapis.com/css?family=Roboto);
        /* The rest of your CSS here */
    </style>
</head>
<!--[if (gte mso 9)|(IE)]><table border="0"  cellpadding="0" cellspacing="0" width="600" align="center"><tr><td><![endif]-->

<body>

    <table width="100%" style=" max-width: 600px;height: 7px;background: #fb743c;text-align:center;" align="center"
        border="0" cellpadding="0" cellspacing="0">
        <tbody>
            <tr style="border-spacing: 0; border-collapse: collapse; padding: 0;">
            </tr>
        </tbody>
    </table>

    <table width="100%" style="max-width: 600px; background-color:#fff;padding-top: 40px;" align="center" border="0"
        cellpadding="0" cellspacing="0">
        <tbody>
            <tr style="border-spacing: 0; border-collapse: collapse; padding: 0;">
                <td align="center">

                    <a href="https://www.abc.es/cursos-tajamar"><img alt=""
                            src="https://vocento.emsecure.net/images/ABC/tajamar_150px.png"
                            style="width: 100%;max-width: 150px;display: block " height="auto" /></a>

                </td>
            </tr>
        </tbody>
    </table>




    <table width="100%" style="max-width: 600px;background-color: #fff;" align="center" border="0" cellpadding="0"
        cellspacing="0">
        <tbody>
            <tr border="0" cellpadding="0" cellspacing="0">
                <td
                    style="padding-left: 80px; padding-top: 50px;font-size: 14px;font-family:Roboto, Arial, Helvetica, sans-serif;">
                    Hola ' . $userdata['first_name'] . ' ' . $userdata['last_name'] . ',
                </td>
            </tr>
            <tr border="0" cellpadding="0" cellspacing="0">
                <td
                    style="padding-left: 80px; padding-top: 35px;font-size: 14px;font-family:Roboto, Arial, Helvetica, sans-serif;">
                    Gracias por ponerte en contacto con nosotros. Hemos recibido este mesaje tuyo solicitando información, te contestaremos lo antes posible.
                </td>
            </tr>
        </tbody>
    </table>


    <table width="100%" style="max-width: 600px;background:#fff; padding-top: 30px;" align="center" border="0"
        cellpadding="0" cellspacing="0">
        <tbody>
            <tr>
                <td align="center" style="padding: 0 40px;">
                    <!--[if (gte mso 9)|(IE)]><table width="285" border="0" cellspacing="0" cellpadding="0" align="center" style="display:inline-block;"><tr><td><![endif]-->

                    <table width="100%" align="center" border="0" cellspacing="0" cellpadding="0"
                        style="border: 1px solid #fb743c; ">
                        <tbody>
                            <tr>
                                <td width="100%" align="left">
                                    <table cellpadding="0" cellspacing="0" border="0"
                                        style="padding-top: 23px; background-color:#fff">
                                        <tbody>

                                            <tr>
                                                <td align="left" style="padding: 10px 21px 10px 21px">
                                                    <ul
                                                        style="font-size: 13px;font-family:Roboto, Arial, Helvetica, sans-serif;">
                                                        <li style="padding-bottom: 5px"><strong>Tu mensaje: </strong>' . $observaciones . '</li>

                                                    </ul>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </td>

                            </tr>

                        </tbody>
                    </table>

                    <!--[if (gte mso 9)|(IE)]>
                          </td><td><![endif]-->
                </td>
            </tr>
        </tbody>
    </table>
    <table width="100%" style="max-width: 600px;background-color: #fff;padding-bottom: 38px" align="center" border="0"
        cellpadding="0" cellspacing="0">
        <tbody>
            <tr border="0" cellpadding="0" cellspacing="0">
                <td align="left"
                style="padding-left: 80px; padding-top: 50px;font-size: 14px;font-family:Roboto, Arial, Helvetica, sans-serif;">
                    Este e-mail se ha enviado via formulario del curso <span
                        style="color: #fb743c; font-weight: bold">"' . $formdata["tipo-curso"] . '"</span>
                </td>
            </tr>
        </tbody>
    </table>
    

    <table width="100%" style="max-width: 600px; background-color:#fff;padding-top: 3px;" align="center" border="0"
        cellpadding="0" cellspacing="0">
        <tbody>
            <tr style="border-spacing: 0; border-collapse: collapse; padding: 0;">
                <td align="center" ">
        
          <a href=" https://www.abc.es/cursos-tajamar/"> <img alt=""
                    src="https://vocento.emsecure.net/images/ABC/img-footer-n.jpg"
                    style="width: 100%;max-width: 600px;display: block " height="auto" /></a>

                </td>
            </tr>
        </tbody>
    </table>
    
    <table width="100%" style="max-width: 600px;background-color: #fff;padding-top: 33px" align="center" border="0"
        cellpadding="0" cellspacing="0">
        <tbody>
            <tr border="0" cellpadding="0" cellspacing="0">
                <td align="center"
                    style="font-size: 14px;  color: #E3001B;font-family:Roboto, Arial, Helvetica, sans-serif;padding-top: 5px;">
                    <strong>
            <tr border="0" cellpadding="0" cellspacing="0">
                <td align="left"
                    style="color: #798691;font-size: 10px;font-family:Roboto, Arial, Helvetica, sans-serif;padding: 0 50px 22px 50px">
                    Sus datos personales forman parte de un fichero automatizado propiedad de Diario ABC S.L., y son
                    tratados de conformidad con lo dispuesto en su Política de privacidad. Además de lo allí dispuesto,
                    podrá modificar sus preferencias en cuanto a la recepción de comunicaciones en su perfil de usuario:
                    www.abc.es.
                </td>
            </tr>
        </tbody>
    </table>
</body>

<!--[if (gte mso 9)|(IE)]></td></tr></table><![endif]-->
	';
    } else {
        $userdata['first_name'] = $formdata["nombre"];
        $userdata['last_name'] = $formdata["apellidos"];
        $telefono = $formdata["telefono"];
        $userdata['user_email'] = $formdata["email"];
        $observaciones = $formdata["observaciones"];
        $solicitudRegistro = '1';
        $mailContent = '
	<head>
    <meta name="ROBOTS" content="NOINDEX, NOFOLLOW">
    <meta name="referrer" content="no-referrer">
    <meta name="viewport" content="width=device-width">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title>inscripcion</title>
    <style>
        @import url(http://fonts.googleapis.com/css?family=Roboto);
        /* The rest of your CSS here */
    </style>
</head>
<!--[if (gte mso 9)|(IE)]><table border="0"  cellpadding="0" cellspacing="0" width="600" align="center"><tr><td><![endif]-->

<body>


    <table width="100%" style=" max-width: 600px;height: 7px;background: #fb743c;text-align:center;" align="center"
        border="0" cellpadding="0" cellspacing="0">
        <tbody>
            <tr style="border-spacing: 0; border-collapse: collapse; padding: 0;">
            </tr>
        </tbody>
    </table>

    <table width="100%" style="max-width: 600px; background-color:#fff;padding-top: 40px;" align="center" border="0"
        cellpadding="0" cellspacing="0">
        <tbody>
            <tr style="border-spacing: 0; border-collapse: collapse; padding: 0;">
                <td align="center">

                    <a href="https://www.abc.es/cursos-tajamar/"><img alt=""
                            src="https://vocento.emsecure.net/images/ABC/tajamar_150px.png"
                            style="width: 100%;max-width: 150px;display: block " height="auto" /></a>

                </td>
            </tr>
        </tbody>
    </table>




    <table width="100%" style="max-width: 600px;background-color: #fff;" align="center" border="0" cellpadding="0"
        cellspacing="0">
        <tbody>
            <tr border="0" cellpadding="0" cellspacing="0">
                <td
                    style="padding-left: 80px; padding-top: 50px;font-size: 14px;font-family:Roboto, Arial, Helvetica, sans-serif;">
                    Hola ' . $userdata['first_name'] . ' ' . $userdata['last_name'] . ',
                </td>
            </tr>
            <tr border="0" cellpadding="0" cellspacing="0">
                <td
                    style="padding-left: 80px; padding-top: 35px;font-size: 14px;font-family:Roboto, Arial, Helvetica, sans-serif;">
                    Gracias por tu interés en nuestro curso <span
                        style="color: #fb743c; font-weight: bold">"' . $formdata["tipo-curso"] . '"</span>. Hemos recibido tu solicitud de
                    registro, nos pondremos en contacto contigo lo antes posible.
                </td>
            </tr>
        </tbody>
    </table>


    <table width="100%" style="max-width: 600px;background:#fff; padding-top: 30px;" align="center" border="0"
        cellpadding="0" cellspacing="0">
        <tbody>
            <tr>
                <td align="center" style="padding: 0 40px;">
                    <!--[if (gte mso 9)|(IE)]><table width="285" border="0" cellspacing="0" cellpadding="0" align="center" style="display:inline-block;"><tr><td><![endif]-->

                    <table width="100%" align="center" border="0" cellspacing="0" cellpadding="0"
                        style="border: 1px solid #fb743c; ">
                        <tbody>
                            <tr>
                                <td width="100%" align="left">
                                    <table cellpadding="0" cellspacing="0" border="0"
                                        style="padding-top: 23px; background-color:#fff">
                                        <tbody>

                                            <tr>
                                                <td align="left" style="padding: 10px 21px 10px 21px">
                                                    <ul
                                                        style="font-size: 13px;font-family:Roboto, Arial, Helvetica, sans-serif;">
                                                        <li style="padding-bottom: 5px"><strong>Tu mensaje: </strong>' . $observaciones . '</li>

                                                    </ul>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </td>

                            </tr>

                        </tbody>
                    </table>

                    <!--[if (gte mso 9)|(IE)]>
                          </td><td><![endif]-->
                </td>
            </tr>
        </tbody>
    </table>
    <table width="100%" style="max-width: 600px;background-color: #fff;padding-bottom: 38px" align="center" border="0"
        cellpadding="0" cellspacing="0">
        <tbody>
            <tr border="0" cellpadding="0" cellspacing="0">
                <td align="left"
                style="padding-left: 80px; padding-top: 50px;font-size: 14px;font-family:Roboto, Arial, Helvetica, sans-serif;">
                    Este e-mail se ha enviado via formulario del curso <span
                        style="color: #fb743c; font-weight: bold">"' . $formdata["tipo-curso"] . '"</span>
                </td>
            </tr>
        </tbody>
    </table>
    

    <table width="100%" style="max-width: 600px; background-color:#fff;padding-top: 3px;" align="center" border="0"
        cellpadding="0" cellspacing="0">
        <tbody>
            <tr style="border-spacing: 0; border-collapse: collapse; padding: 0;">
                <td align="center" ">
        
          <a href=" https://www.abc.es/cursos-tajamar"> <img alt=""
                    src="https://vocento.emsecure.net/images/ABC/img-footer-n.jpg"
                    style="width: 100%;max-width: 600px;display: block " height="auto" /></a>

                </td>
            </tr>
        </tbody>
    </table>
    
    <table width="100%" style="max-width: 600px;background-color: #fff;padding-top: 33px" align="center" border="0"
        cellpadding="0" cellspacing="0">
        <tbody>
            <tr border="0" cellpadding="0" cellspacing="0">
                <td align="center"
                    style="font-size: 14px;  color: #E3001B;font-family:Roboto, Arial, Helvetica, sans-serif;padding-top: 5px;">
                    <strong>
            <tr border="0" cellpadding="0" cellspacing="0">
                <td align="left"
                    style="color: #798691;font-size: 10px;font-family:Roboto, Arial, Helvetica, sans-serif;padding: 0 50px 22px 50px">
                    Sus datos personales forman parte de un fichero automatizado propiedad de Diario ABC S.L., y son
                    tratados de conformidad con lo dispuesto en su Política de privacidad. Además de lo allí dispuesto,
                    podrá modificar sus preferencias en cuanto a la recepción de comunicaciones en su perfil de usuario:
                    www.abc.es.
                </td>
            </tr>
        </tbody>
    </table>
</body>



<!--[if (gte mso 9)|(IE)]></td></tr></table><![endif]-->
	';
    }


    if (!email_exists($userdata['user_email'])) {
        /**
         * creamos el usuario y guardamos sus datos
         */
        $user_id = wp_insert_user($userdata);

        $tipoSolicitud = [
            'tipoSolicitud' => $formdata['your-option'][0],
            'curso'            => $formdata["tipo-curso"],
            'observaciones' => $observaciones
        ];

        update_user_meta($user_id, 'solicitudes', $tipoSolicitud);
        update_user_meta($user_id, 'telefono', $telefono);

        if (get_user_meta($user->ID, 'solicitudInformacion', true) == '0') {
            update_user_meta($user_id, 'solicitudInformacion', $solicitudInformacion);
        }

        if (get_user_meta($user->ID, 'solicitudRegistro', true) == '0') {
            update_user_meta($user_id, 'solicitudRegistro', $solicitudRegistro);
        }
    } else {
        /**
         * actualizamos los metas del usuario con los nuevos cursos
         */
        $user = get_user_by('email', $userdata['user_email']);
        $user_phone = get_user_meta($user->ID, 'telefono', true);
        if (!$user_phone || $user_phone != "") {
            update_user_meta($user->ID, 'telefono', $telefono);
        }

        $tipoSolicitud = array(
            'tipoSolicitud' => $formdata['your-option'][0],
            'curso'            => $formdata["tipo-curso"],
            'observaciones' => $observaciones
        );

        $solicitudes = get_user_meta($user->ID, 'solicitudes', true);
        if (empty($solicitudes) || $solicitudes == "") {
            $sol[] = $tipoSolicitud;
            update_user_meta($user->ID, 'solicitudes', $sol, false);
        } else {
            $solicitudes[] = $tipoSolicitud;
            update_user_meta($user->ID, 'solicitudes', $solicitudes, false);
        }
        if (!$user_phone || $user_phone != "") {
            update_user_meta($user->ID, 'telefono', $telefono);
        }
        if (get_user_meta($user->ID, 'solicitudInformacion', true) == '0') {
            update_user_meta($user_id, 'solicitudInformacion', $solicitudInformacion);
        }
        if (get_user_meta($user->ID, 'solicitudRegistro', true) == '0') {
            update_user_meta($user_id, 'solicitudRegistro', $solicitudRegistro);
        }
    }


    $mail = $cfdata->prop('mail');
    $mail_2 = $cfdata->prop('mail_2');
    $mail['body'] = $mailContent;
    $mail_2['body'] = $mailContent;
    $mail["sender"] = "Cursos Tajamar <cursos-tajamar@abc.es>";
    $mail_2["sender"] = "Cursos Tajamar <cursos-tajamar@abc.es>";
    $mail_2['subject'] = $formdata['your-option'][0];
    $mail_2['recipient'] = $userdata['user_email'];
    $cfdata->set_properties(array('mail' => $mail));
    $cfdata->set_properties(array('mail_2' => $mail_2));

    return $cfdata;
}

add_action('wpcf7_before_send_mail', 'create_user_from_registration', 1, 2);


/**
 * Crear menú para exportar usuarios
 */
add_action('admin_menu', 'awesome_page_create');
function awesome_page_create()
{
    add_menu_page('Gestion Usuarios Page', 'Gestión Usuarios', 'edit_posts', 'manage_users', 'manage_users_page_display', '', 24);
}

function manage_users_page_display()
{
    echo '<h1>Exportación Usuarios</h1>';
?>
    <div class='alignleft actions' style='margin: 1%;'>
        <a href='<?php echo get_stylesheet_directory_uri(); ?>/exportexcel/exportuserInscritos.php' style="text-decoration: none">
            <input type='button' name='exportUsersInscritos' id='exportUsersInscritos' class='button' value='Listado Inscritos'>
        </a>
        <a href='<?php echo get_stylesheet_directory_uri(); ?>/exportexcel/exportuserInteresados.php' style='margin-left:20px;'>
            <input type='button' name='exportUsersInteresados' id='exportUsersInteresados' class='button' value='Listado Interesados'>
        </a>
    </div>
    <br class='clear'>
<?php
}

add_action('admin_init', function () {
    // Redirect any user trying to access comments page
    global $pagenow;

    if ($pagenow === 'edit-comments.php') {
        wp_redirect(admin_url());
        exit;
    }

    // Remove comments metabox from dashboard
    remove_meta_box('dashboard_recent_comments', 'dashboard', 'normal');

    // Disable support for comments and trackbacks in post types
    foreach (get_post_types() as $post_type) {
        if (post_type_supports($post_type, 'comments')) {
            remove_post_type_support($post_type, 'comments');
            remove_post_type_support($post_type, 'trackbacks');
        }
    }
});

// Close comments on the front-end
add_filter('comments_open', '__return_false', 20, 2);
add_filter('pings_open', '__return_false', 20, 2);

// Hide existing comments
add_filter('comments_array', '__return_empty_array', 10, 2);

// Remove comments page in menu
add_action('admin_menu', function () {
    remove_menu_page('edit-comments.php');
});

// Remove comments links from admin bar
add_action('init', function () {
    if (is_admin_bar_showing()) {
        remove_action('admin_bar_menu', 'wp_admin_bar_comments_menu', 60);
    }
});
