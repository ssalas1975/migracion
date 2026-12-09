<?php

/**
 * @param WPCF7_ContactForm $cfdata
 * @return array
 */
function form_action_inscripcion_cortometraje(WPCF7_ContactForm $cfdata)
{
    if ($cfdata->title() === 'inscripcion_cortometraje') {

        try {
            // habilitamos el envio de email
            $wpcf7            = WPCF7_ContactForm::get_current();
            $wpcf7->skip_mail = false;

            // obtenemos los datos del form
            $submission = WPCF7_Submission::get_instance();
            $formData   = sanitize_post($submission->get_posted_data());

            // Preparamos data
            $userId   = get_current_user_id();
            $dateTime = new DateTime();

            //ChromePhp::log('FORMDATA', $formData);

            // Montamos el post Data
            $postData = array(
                'post_author' => $userId,
                'post_title' => $formData['ctitulo'],
                'post_status' => 'draft',
                'post_type' => 'cortometrajes',
                'post_excerpt' => $formData['sinopsis'],
                'guid' => uniqid('fibabc_' . $dateTime->format('Y') . '_')
            );

            // Insertamos Post y metadatos
            $fieldData = array(
                'director' => $formData['director'],

                'email_contacto' => $formData['email-contacto'],
                'telefono_contacto' => $formData['tel-contacto'],
                'uid_gigya' => $formData['uid_gigya'],
                'nombre_usuario' => $formData['nombre_usuario'],

                'duracion' => $formData['duracion'] ,
                'duracion_seg' => $formData['duracion_segundos'],
                'genero' => $formData['genero'],
                'categoria' => $formData['categoria'],
                'pais' => $formData['pais'],
                'reparto' => $formData['reparto'],
                'guion' => $formData['guion'],
                'director_fotografia' => $formData['director_fotografia'],
                'musica' => $formData['musica'],
                'sinopsis' => $formData['sinopsis'],
                'distribucion' => $formData['distribucion'],
                'corto_espanol_ficcion' => ($formData['corto_espanol_ficcion'][0] !== '') ? 1 : 0,
                'corto_america_latina' => ($formData['corto_america_latina'][0] !== '') ? 1 : 0,
                'estrenado_en_espana' => ($formData['estrenado_en_espana'][0] !== '') ? 1 : 0,
                'corto_animacion' => ($formData['corto_animacion'][0] !== '') ? 1 : 0,
                'editado_con_kinemaster' => ($formData['editado_con_kinemaster'][0] !== '') ? 1 : 0,
                'fecha_estreno' => $formData['fecha_estreno'],
                'productora' => $formData['productora'],
                'fecha_produccion' => $formData['fecha_produccion'],
                'premios' => $formData['premios'],
                'receptor' => $formData['receptor'],
                //ABCFIB- 152: Añadir campo "Nacionalidad del director o directores" a los 3 formularios de Inscripción
                'nacionalidad_director' => $formData['nacionalidad_director'],
                'brightcove_views' => '0'
                //,'candidato_id' => 'fake_' . time()
            );
            $postId    = CFS()->save($fieldData, $postData);

            // Error handler, retornamos con la redireccion a error
            if ($postId instanceof WP_Error) {
                add_filter('wpcf7_display_message', 'filter_wpcf7_display_message', 10, 2);
                $wpcf7->set_properties(array(
                    'additional_settings' => "on_sent_ok: \"location.replace('/error');\""
                ));
                //ChromePhp::log('Form error', $postId->get_error_code(), $postId->get_error_message(), $formData);
                return array();
            }

            // Obtenemos la imagen
            $imageName     = $formData["fotograma"];
            $newSlugName  = sanitize_title( $formData['ctitulo'] );
            $newExtension = pathinfo($imageName, PATHINFO_EXTENSION);
            $newImageName = $newSlugName . '-' . time() .  '.' . $newExtension;

            $uploadedFiles = $submission->uploaded_files();
            $imageLocation = $uploadedFiles['fotograma'];
            $content       = file_get_contents($imageLocation);
            $upload        = wp_upload_bits($newImageName, '', $content);
            $filename      = $upload['file'];

            require_once(ABSPATH . 'wp-admin/includes/admin.php');
            require_once(ABSPATH . 'wp-admin/includes/image.php');

            // Creamos el medio con la imagen
            $wp_filetype = wp_check_filetype(basename($filename), null);
            $attachment  = array(
                'post_mime_type' => $wp_filetype['type'],
                'post_title' => $newSlugName . '-' . time(),
                'post_content' => '',
                'post_status' => 'inherit'
            );

            $attach_id   = wp_insert_attachment($attachment, $filename, $postId);
            // Asociamos el medio y el post
            $attach_data = wp_generate_attachment_metadata($attach_id, $filename);
            wp_update_attachment_metadata($attach_id, $attach_data);
            update_post_meta($postId, "_thumbnail_id", $attach_id);

            if( (isset($formData['no-recibir-notificaciones-check'])) && ($formData['no-recibir-notificaciones-check'] == 'true') ){
                $fibabcEmail = 'fibabc@abc.es';
                 wp_mail(
                    $fibabcEmail,
                    'No deseo recibir información por vía electrónica sobre futuras ediciones del FIBABC',
                    $formData['nombre_usuario'] . ' con email: '. $formData['email_usuario'].' no desea recibir información por vía electrónica sobre futuras ediciones del FIBABC',
                     array('From: FIBABC -Wordpress <fibabc@abc.es>')
                );
            }

            // Redireccionamos
            add_filter('wpcf7_display_message', 'filter_wpcf7_display_message', 10, 2);
            $wpcf7->set_properties(array(
                'additional_settings' => "on_sent_ok: \"$('img.ajax-loader').hide();sendCSInscripcion();\""
            ));

            // Logs
//            ChromePhp::log('Id de post insertado', $postId);
//            ChromePhp::log('Nombre de la imagen', $imageName);
//            ChromePhp::log('Path de la imagen', $imageLocation);
//            ChromePhp::log('Id de medio imagen', $attach_id);

        }catch (Exception $e){
            echo "Excepción capturada:".$e->getMessage();
        }
    }

    if ($cfdata->title() === 'inscripcion_corto_60segs') {

        try {
            // habilitamos el envio de email
            $wpcf7            = WPCF7_ContactForm::get_current();
            $wpcf7->skip_mail = false;

            // obtenemos los datos del form
            $submission = WPCF7_Submission::get_instance();
            $formData   = sanitize_post($submission->get_posted_data());

            // Preparamos data
            $userId   = get_current_user_id();
            $dateTime = new DateTime();

            //ChromePhp::log('FORMDATA', $formData);

            // Montamos el post Data
            $postData = array(
                'post_author' => $userId,
                'post_title' => $formData['ctitulo'],
                'post_status' => 'draft',
                'post_type' => '-60seg',
                'post_excerpt' => $formData['sinopsis'],
                'guid' => uniqid('fibabc_' . $dateTime->format('Y') . '_')
            );

            // Obtenemos la imagen
            $imageName     = $formData["fotograma"];
            $newSlugName  = sanitize_title( $formData['ctitulo'] );
            $newExtension = pathinfo($imageName, PATHINFO_EXTENSION);
            $newImageName = $newSlugName . '-' . time() . '.' . $newExtension;

            $uploadedFiles = $submission->uploaded_files();
            $imageLocation = $uploadedFiles['fotograma'];
            $content       = file_get_contents($imageLocation);
            $upload        = wp_upload_bits($newImageName, '', $content);
            $filename      = $upload['file'];

            require_once(ABSPATH . 'wp-admin/includes/admin.php');
            require_once(ABSPATH . 'wp-admin/includes/image.php');

            /* INICIO Subida de Video */
            // Obtenemos el video
            $videoName     = $formData["subetu60segs"];
            $videoLocation = $uploadedFiles['subetu60segs'];
            $contentVideo       = file_get_contents($videoLocation);

            $newVideoExtension = pathinfo($videoName, PATHINFO_EXTENSION);
            $newVideoName = $newSlugName . '-' .  time() . '.' . $newVideoExtension;
            $videoID = fibabc_upload_bc($formData, $uploadedFiles, $postData['post_type'], $contentVideo, $newVideoName);

            if(empty($formData['fecha_estreno'])){
                $formData['fecha_estreno'] = 'Sin estrenar';
            }

            // Insertamos Post y metadatos
            $fieldData = array(
                'director' => $formData['director'],

                'email_contacto' => $formData['email-contacto'],
                'telefono_contacto' => $formData['tel-contacto'],
                'uid_gigya' => $formData['uid_gigya'],
                'nombre_usuario' => $formData['nombre_usuario'],

                'duracion' => $formData['duracion'] ,
                'duracion_seg' => $formData['duracion_segundos'],
                'genero' => $formData['genero'],
                'categoria' => $formData['categoria'],
                'pais' => $formData['pais'],
                'reparto' => $formData['reparto'],
                'guion' => $formData['guion'],
                'director_fotografia' => $formData['director_fotografia'],
                'musica' => $formData['musica'],
                'sinopsis' => $formData['sinopsis'],
                'corto_animacion' => ($formData['corto_animacion'][0] !== '') ? 1 : 0,
                'editado_con_kinemaster' => ($formData['editado_con_kinemaster'][0] !== '') ? 1 : 0,
                'fecha_estreno' => $formData['fecha_estreno'],
                'productora' => $formData['productora'],
                'fecha_produccion' => $formData['fecha_produccion'],
                'premios' => $formData['premios'],
                'receptor' => $formData['receptor'],
                //'candidato_id' => 'fake_' . time(),
                //ABCFIB- 152: Añadir campo "Nacionalidad del director o directores" a los 3 formularios de Inscripción
                'nacionalidad_director' => $formData['nacionalidad_director'],
                'brightcove_views' => '0',
                'brightcove_id' => $videoID
            );
            $postId    = CFS()->save($fieldData, $postData);

            // Error handler, retornamos con la redireccion a error
            if ($postId instanceof WP_Error) {
                add_filter('wpcf7_display_message', 'filter_wpcf7_display_message', 10, 2);
                $wpcf7->set_properties(array(
                    'additional_settings' => "on_sent_ok: \"location.replace('/error');\""
                ));
                //ChromePhp::log('Form error', $postId->get_error_code(), $postId->get_error_message(), $formData);
                return array();
            }

            // Creamos el medio con la imagen
            $wp_filetype = wp_check_filetype(basename($filename), null);
            $attachment  = array(
                'post_mime_type' => $wp_filetype['type'],
                'post_title' => $newSlugName . '-' . time(),
                'post_content' => '',
                'post_status' => 'inherit'
            );

            $attach_id   = wp_insert_attachment($attachment, $filename, $postId);
            // Asociamos el medio y el post
            $attach_data = wp_generate_attachment_metadata($attach_id, $filename);
            wp_update_attachment_metadata($attach_id, $attach_data);
            update_post_meta($postId, "_thumbnail_id", $attach_id);

            if( (isset($formData['no-recibir-notificaciones-check'])) && ($formData['no-recibir-notificaciones-check'] == 'true') ){
                $fibabcEmail = 'fibabc@abc.es';
                wp_mail(
                    $fibabcEmail,
                    'No deseo recibir información por vía electrónica sobre futuras ediciones del FIBABC',
                    $formData['nombre_usuario'] . ' con email: '. $formData['email_usuario'].' no desea recibir información por vía electrónica sobre futuras ediciones del FIBABC',
                    array('From: FIBABC -Wordpress <fibabc@abc.es>')
                );
            }

            // Redireccionamos
            add_filter('wpcf7_display_message', 'filter_wpcf7_display_message', 10, 2);
            $wpcf7->set_properties(array(
                'additional_settings' => "on_sent_ok: \"$('img.ajax-loader').hide();sendCSInscripcion();\""
            ));

            // Logs
//            ChromePhp::log('Id de post insertado', $postId);
//            ChromePhp::log('Nombre de la imagen', $imageName);
//            ChromePhp::log('Path de la imagen', $imageLocation);
//            ChromePhp::log('Id de medio imagen', $attach_id);

        }catch (Exception $e){
            echo "Excepción capturada:".$e->getMessage();
        }
    }


    if ($cfdata->title() === 'inscripcion_corto_icortos') {

        try {
            // habilitamos el envio de email
            $wpcf7            = WPCF7_ContactForm::get_current();
            $wpcf7->skip_mail = false;

            // obtenemos los datos del form
            $submission = WPCF7_Submission::get_instance();
            $formData   = sanitize_post($submission->get_posted_data());

            // Preparamos data
            $userId   = get_current_user_id();
            $dateTime = new DateTime();

            //ChromePhp::log('FORMDATA', $formData);

            // Montamos el post Data
            $postData = array(
                'post_author' => $userId,
                'post_title' => $formData['ctitulo'],
                'post_status' => 'draft',
                'post_type' => 'i-cortos',
                'post_excerpt' => $formData['sinopsis'],
                'guid' => uniqid('fibabc_' . $dateTime->format('Y') . '_')
            );

            // Obtenemos la imagen
            $imageName     = $formData["fotograma"];
            $newSlugName  = sanitize_title( $formData['ctitulo'] );
            $newExtension = pathinfo($imageName, PATHINFO_EXTENSION);
            $newImageName = $newSlugName . '-' . time(). '.' . $newExtension;

            $uploadedFiles = $submission->uploaded_files();
            $imageLocation = $uploadedFiles['fotograma'];
            $content       = file_get_contents($imageLocation);
            $upload        = wp_upload_bits($newImageName, '', $content);
            $filename      = $upload['file'];

            require_once(ABSPATH . 'wp-admin/includes/admin.php');
            require_once(ABSPATH . 'wp-admin/includes/image.php');

            /* INICIO Subida de Video */
            // Obtenemos el video
            $videoName     = $formData["subetuicorto"];
            $videoLocation = $uploadedFiles['subetuicorto'];
            $contentVideo       = file_get_contents($videoLocation);

            $newVideoExtension = pathinfo($videoName, PATHINFO_EXTENSION);
            $newVideoName = $newSlugName . '-' . time() . '.' . $newVideoExtension;
            $videoID = fibabc_upload_bc($formData, $uploadedFiles, $postData['post_type'], $contentVideo, $newVideoName);

            // Insertamos Post y metadatos
            $fieldData = array(
                'director' => $formData['director'],

                'email_contacto' => $formData['email-contacto'],
                'telefono_contacto' => $formData['tel-contacto'],
                'uid_gigya' => $formData['uid_gigya'],
                'nombre_usuario' => $formData['nombre_usuario'],

                'duracion' => $formData['duracion'] ,
                'duracion_seg' => $formData['duracion_segundos'],
                'genero' => $formData['genero'],
                'categoria' => $formData['categoria'],
                'pais' => $formData['pais'],
                'reparto' => $formData['reparto'],
                'guion' => $formData['guion'],
                'director_fotografia' => $formData['director_fotografia'],
                'musica' => $formData['musica'],
                'sinopsis' => $formData['sinopsis'],
                'distribucion' => $formData['distribucion'],
                'estrenado_en_espana' => ($formData['estrenado_en_espana'][0] !== '') ? 1 : 0,
                'corto_animacion' => ($formData['corto_animacion'][0] !== '') ? 1 : 0,
                'editado_con_kinemaster' => ($formData['editado_con_kinemaster'][0] !== '') ? 1 : 0,
                'fecha_estreno' => $formData['fecha_estreno'],
                'productora' => $formData['productora'],
                'fecha_produccion' => $formData['fecha_produccion'],
                'premios' => $formData['premios'],
                'receptor' => $formData['receptor'],
                //'candidato_id' => 'fake_' . time(),
                'brightcove_views' => '0',
                //ABCFIB- 152: Añadir campo "Nacionalidad del director o directores" a los 3 formularios de Inscripción
                'nacionalidad_director' => $formData['nacionalidad_director'],
                'brightcove_id' => $videoID
            );
            $postId    = CFS()->save($fieldData, $postData);

            // Error handler, retornamos con la redireccion a error
            if ($postId instanceof WP_Error) {
                add_filter('wpcf7_display_message', 'filter_wpcf7_display_message', 10, 2);
                $wpcf7->set_properties(array(
                    'additional_settings' => "on_sent_ok: \"location.replace('/error');\""
                ));
                //ChromePhp::log('Form error', $postId->get_error_code(), $postId->get_error_message(), $formData);
                return array();
            }

            // Creamos el medio con la imagen
            $wp_filetype = wp_check_filetype(basename($filename), null);
            $attachment  = array(
                'post_mime_type' => $wp_filetype['type'],
                'post_title' => $newSlugName . '-' . time(),
                'post_content' => '',
                'post_status' => 'inherit'
            );

            $attach_id   = wp_insert_attachment($attachment, $filename, $postId);
            // Asociamos el medio y el post
            $attach_data = wp_generate_attachment_metadata($attach_id, $filename);
            wp_update_attachment_metadata($attach_id, $attach_data);
            update_post_meta($postId, "_thumbnail_id", $attach_id);

            if( (isset($formData['no-recibir-notificaciones-check'])) && ($formData['no-recibir-notificaciones-check'] == 'true') ){
                $fibabcEmail = 'fibabc@abc.es';
                wp_mail(
                    $fibabcEmail,
                    'No deseo recibir información por vía electrónica sobre futuras ediciones del FIBABC',
                    $formData['nombre_usuario'] . ' con email: '. $formData['email_usuario'].' no desea recibir información por vía electrónica sobre futuras ediciones del FIBABC',
                    array('From: FIBABC -Wordpress <fibabc@abc.es>')
                );
            }

            // Redireccionamos
            add_filter('wpcf7_display_message', 'filter_wpcf7_display_message', 10, 2);
            $wpcf7->set_properties(array(
                'additional_settings' => "on_sent_ok: \"$('img.ajax-loader').hide();sendCSInscripcion();\""
            ));

            // Logs
//            ChromePhp::log('Id de post insertado', $postId);
//            ChromePhp::log('Nombre de la imagen', $imageName);
//            ChromePhp::log('Path de la imagen', $imageLocation);
//            ChromePhp::log('Id de medio imagen', $attach_id);

        }catch (Exception $e){
            echo "Excepción capturada:".$e->getMessage();
        }
    }
}

add_action('wpcf7_before_send_mail', 'form_action_inscripcion_cortometraje', 1);