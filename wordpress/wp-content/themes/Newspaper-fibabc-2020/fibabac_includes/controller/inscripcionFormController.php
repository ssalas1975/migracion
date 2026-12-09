<?php
/**
 * @param WPCF7_ContactForm $cfdata
 * @return array
 */
function form_action_inscripcion_cortometraje2020(WPCF7_ContactForm $cfdata)
{
    if ($cfdata->title() === 'inscripcion_cortometraje') {
        $error = false;
        try {
            // habilitamos el envio de email
            $wpcf7            = WPCF7_ContactForm::get_current();
            // obtenemos los datos del form
            $submission = WPCF7_Submission::get_instance();
            $formData   = sanitize_post($submission->get_posted_data());

            // Preparamos data
            $userId   = get_current_user_id();
            $dateTime = new DateTime();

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
//                'editado_con_kinemaster' => ($formData['editado_con_kinemaster'][0] !== '') ? 1 : 0,
                'fecha_estreno' => $formData['fecha_estreno'],
                'productora' => $formData['productora'],
                'fecha_produccion' => $formData['fecha_produccion'],
                'premios' => $formData['premios'],
                'receptor' => $formData['receptor'],
                //ABCFIB- 152: Añadir campo "Nacionalidad del director o directores" a los 3 formularios de Inscripción
                'nacionalidad_director' => $formData['nacionalidad_director'],
                'instagram_url' => $formData['instagram_url'],
                'twitter_url' => $formData['twitter_url'],
                'provincia' => $formData['provincia'],
                'brightcove_views' => '0'
                //,'candidato_id' => 'fake_' . time()
            );
            $postId    = CFS()->save($fieldData, $postData);

            if ( is_wp_error( $postId ) ) {
                $error = true;
            } else {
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
            }

            if(isset($error) && $error === true) {
                manageErrorFibabcWPCF7();
            }

            return $wpcf7;

        }catch (Exception $e){
            manageErrorFibabcWPCF7();
            return $wpcf7;
        }
    }

    if ($cfdata->title() === 'inscripcion_corto_60segs') {
        $error = false;
        $err_msg = '';
        try {
            // habilitamos el envio de email
            $wpcf7 = WPCF7_ContactForm::get_current();
            // obtenemos los datos del form
            $submission = WPCF7_Submission::get_instance();
            $formData   = sanitize_post($submission->get_posted_data());

            // Preparamos data
            $userId   = get_current_user_id();
            $dateTime = new DateTime();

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
            $infoReturn = fibabc_upload_bc($formData, $uploadedFiles, $postData['post_type'], $contentVideo, $newVideoName);

            $videoID = $infoReturn['idVideo'];
            $uploadSuccess = $infoReturn['success'];

            if(empty($formData['fecha_estreno'])){
                $formData['fecha_estreno'] = 'Sin estrenar';
            }

            if ($uploadSuccess) {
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
//                    'editado_con_kinemaster' => ($formData['editado_con_kinemaster'][0] !== '') ? 1 : 0,
                    'fecha_estreno' => $formData['fecha_estreno'],
                    'productora' => $formData['productora'],
                    'fecha_produccion' => $formData['fecha_produccion'],
                    'premios' => $formData['premios'],
                    'receptor' => $formData['receptor'],
                    //ABCFIB- 152: Añadir campo "Nacionalidad del director o directores" a los 3 formularios de Inscripción
                    'nacionalidad_director' => $formData['nacionalidad_director'],
                    'instagram_url' => $formData['instagram_url'],
                    'twitter_url' => $formData['twitter_url'],
                    'provincia' => $formData['provincia'],
                    'brightcove_views' => '0',
                    'brightcove_id' => $videoID
                    //'candidato_id' => 'fake_' . time()
                );
                $postId    = CFS()->save($fieldData, $postData);

                if ( is_wp_error( $postId ) ) {
                    $error = true;
                    $err_msg = 'post-type';
                } else {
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
                }

            } else {
                $error = true;
                $err_msg = 'file';
            }

            if(isset($error) && $error === true) {
                if ('file' === $err_msg) {
                    manageFileErrorFibabcWPCF7();
                } elseif ('post-type' === $err_msg) {
                    manageErrorFibabcWPCF7();
                } else {
                    manageErrorFibabcWPCF7();
                }
            }

            return $wpcf7;

        }catch (Exception $e){
            manageErrorFibabcWPCF7();
            return $wpcf7;
        }
    }

    if ($cfdata->title() === 'inscripcion_corto_icortos') {
        $error = false;
        $err_msg = '';
        try {
            // habilitamos el envio de email
            $wpcf7            = WPCF7_ContactForm::get_current();
            // obtenemos los datos del form
            $submission = WPCF7_Submission::get_instance();
            $formData   = sanitize_post($submission->get_posted_data());

            // Preparamos data
            $userId   = get_current_user_id();
            $dateTime = new DateTime();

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
            $infoReturn = fibabc_upload_bc($formData, $uploadedFiles, $postData['post_type'], $contentVideo, $newVideoName);

            $videoID = $infoReturn['idVideo'];
            $uploadSuccess = $infoReturn['success'];

            if ($uploadSuccess) {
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
//                    'editado_con_kinemaster' => ($formData['editado_con_kinemaster'][0] !== '') ? 1 : 0,
                    'fecha_estreno' => $formData['fecha_estreno'],
                    'productora' => $formData['productora'],
                    'fecha_produccion' => $formData['fecha_produccion'],
                    'premios' => $formData['premios'],
                    'receptor' => $formData['receptor'],
                    'brightcove_views' => '0',
                    //ABCFIB- 152: Añadir campo "Nacionalidad del director o directores" a los 3 formularios de Inscripción
                    'nacionalidad_director' => $formData['nacionalidad_director'],
                    'instagram_url' => $formData['instagram_url'],
                    'twitter_url' => $formData['twitter_url'],
                    'provincia' => $formData['provincia'],
                    'brightcove_id' => $videoID
                    //'candidato_id' => 'fake_' . time()
                );
                $postId    = CFS()->save($fieldData, $postData);

                if ( is_wp_error( $postId ) ) {
                    $error = true;
                    $err_msg = 'post-type';
                } else {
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
                }

            } else {
                $error = true;
                $err_msg = 'file';
            }

            if(isset($error) && $error === true) {
                if ('file' === $err_msg) {
                    manageFileErrorFibabcWPCF7();
                } elseif ('post-type' === $err_msg) {
                    manageErrorFibabcWPCF7();
                } else {
                    manageErrorFibabcWPCF7();
                }
            }

            return $wpcf7;

        }catch (Exception $e){
            manageErrorFibabcWPCF7();
            return $wpcf7;
        }
    }
}

add_action('wpcf7_before_send_mail', 'form_action_inscripcion_cortometraje2020', 1);

function abort_mail_sending($contact_form){
    return true;
}

function manageFileErrorFibabcWPCF7 () {
    //quitamos el envio de emails de fibabc en caso de error
    add_filter('wpcf7_skip_mail', 'abort_mail_sending');

    //devolvemos status y mensaje de error a wpcf7 en caso de error (event.detail.apiResponse.status - addEventListener de wpcf7submit)
    add_filter("wpcf7_ajax_json_echo", function ($response, $result) {
        $response["status"] = "mail_sent_ng";
        $err_msg = 'Lo sentimos, ocurrió un error subiendo tu archivo.';
        $response["message"] = $err_msg;
        return $response;
    });
}

function manageErrorFibabcWPCF7 () {
    //quitamos el envio de emails de fibabc en caso de error
    add_filter('wpcf7_skip_mail', 'abort_mail_sending');

    //devolvemos status y mensaje de error a wpcf7 en caso de error (event.detail.apiResponse.status - addEventListener de wpcf7submit)
    add_filter("wpcf7_ajax_json_echo", function ($response, $result) {
        $response["status"] = "mail_sent_ng";
        $err_msg = 'Lo sentimos, ocurrió un error grave creando su inscripción. Por favor, inténtelo de nuevo más tarde.';
        $response["message"] = $err_msg;
        return $response;
    });
}