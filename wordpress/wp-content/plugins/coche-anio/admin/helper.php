<?php

// 1. Registrar el CPT "votacion"
function crear_cpt_votacion() {
    register_post_type('votacion', array(
        'labels' => array(
            'name'          => 'Votaciones',
            'singular_name' => 'Votación',
        ),
        'public'             => false,
        'show_ui'            => true,
        'capability_type'    => 'post',
        'supports'           => array('title'),
        'exclude_from_search'=> true,
    ));
}
add_action('init', 'crear_cpt_votacion');

// 2. Registrar los hooks AJAX
add_action('wp_ajax_registrar_votacion', 'procesar_votacion_ajax');
add_action('wp_ajax_nopriv_registrar_votacion', 'procesar_votacion_ajax');

function procesar_votacion_ajax() {
    // Verificación de Nonce de seguridad
    check_ajax_referer('votacion_nonce_action', 'nonce');

    // Validar parámetros requeridos
    if (empty($_POST['uuid']) || !isset($_POST['contest']) || !isset($_POST['candidate'])) {
        wp_send_json_error(array('message' => 'Parámetros incompletos.'), 400);
    }

    $uuid      = sanitize_text_field($_POST['uuid']);
    $contest   = $_POST['contest'];
    $candidate = $_POST['candidate'];

    // Sanear elementos si vienen como arreglos o strings
    if (is_array($contest)) {
        $contest = array_map('sanitize_text_field', $contest);
    } else {
        $contest = sanitize_text_field($contest);
    }

    if (is_array($candidate)) {
        $candidate = array_map('sanitize_text_field', $candidate);
    } else {
        $candidate = sanitize_text_field($candidate);
    }

    // Consultar si ya existe un registro con el mismo UUID
    $existe = get_posts(array(
        'post_type'      => 'votacion',
        'post_status'    => 'publish',
        'posts_per_page' => 1,
        'fields'         => 'ids',
        'meta_query'     => array(
            // 'relation' => 'AND', // Opcional (es el valor por defecto)
            array(
                'key'     => '_uuid',
                'value'   => sanitize_text_field($uuid),
                'compare' => '=',
            ),
        ),
    ));

    if (!empty($existe)) {
        wp_send_json_error(array(
            'message' => 'Este UUID ya ha sido registrado con anterioridad.',
            'post_id' => $existe[0]
        ), 409);
    }

    // Crear la entrada en la BD
    $post_id = wp_insert_post(array(
        'post_title'  => $uuid,
        'post_type'   => 'votacion',
        'post_status' => 'publish',
    ));

    if (is_wp_error($post_id)) {
        wp_send_json_error(array('message' => 'Error al guardar la votación.'), 500);
    }

    // Guardar metadatos
    update_post_meta($post_id, '_uuid', $uuid);
    update_post_meta($post_id, '_contest_data', $contest.'_'.$uuid);
    update_post_meta($post_id, '_candidate_data', $candidate);

    wp_send_json_success(array(
        'message' => 'Votación registrada correctamente.',
        'post_id' => $post_id
    ), 200);
}



// Registrar hooks AJAX para usuarios autenticados y no autenticados
add_action('wp_ajax_comprobar_votacion_existente', 'procesar_comprobar_votacion_ajax');
add_action('wp_ajax_nopriv_comprobar_votacion_existente', 'procesar_comprobar_votacion_ajax');

function procesar_comprobar_votacion_ajax() {

    // 2. Validar parámetros requeridos
    if (!isset($_POST['contest']) || !isset($_POST['candidate'])) {
        wp_send_json_error(array('message' => 'Faltan datos de contest o candidate.'), 400);
    }

    $contest   = $_POST['contest'];
    $candidate = $_POST['candidate'];
    $userid = $_POST['userid'];

    // Sanear los valores recibidos
    if (is_array($contest)) {
        $contest = array_map('sanitize_text_field', $contest);
    } else {
        $contest = sanitize_text_field($contest);
    }

    if (is_array($candidate)) {
        $candidate = array_map('sanitize_text_field', $candidate);
    } else {
        $candidate = sanitize_text_field($candidate);
    }

    // 3. Definir meta_query según si se reciben valores simples o arreglos
    // Si WordPress serializó un arreglo, 'maybe_serialize' genera la cadena serializada exacta para comparar con '='
    $meta_contest_val   = is_array($contest) ? maybe_serialize($contest) : $contest;
    $meta_candidate_val = is_array($candidate) ? maybe_serialize($candidate) : $candidate;

    // 4. Consultar en la base de datos
    $votaciones = get_posts(array(
        'post_type'      => 'votacion',
        'post_status'    => 'publish',
        'posts_per_page' => 1,
        'fields'         => 'ids',
        'meta_query'     => array(
            'relation' => 'AND',
            array(
                'key'     => '_contest_data',
                'value'   => $meta_contest_val.'_'.$userid,
                'compare' => '=',
            ),
            array(
                'key'     => '_candidate_data',
                'value'   => $meta_candidate_val,
                'compare' => '=',
            ),
        ),
    ));

    // 5. Devolver respuesta según si existe o no
    if (!empty($votaciones)) {
        wp_send_json_success(array(
            'existe'  => false,
            'post_id' => $votaciones[0],
            'message' => 'Ya existe una votación con estos datos.'
        ));
    } else {
        wp_send_json_success(array(
            'existe'  => true,
            'message' => 'No existe ninguna votación previa con estos datos.'
        ));
    }
}



/**
 * 1. Registrar el Meta Box para la galería de imágenes del vehículo
 */
function vehicle_gallery_add_meta_box() {
    add_meta_box(
        'vehicle_gallery_meta_box',          // ID único del metabox
        'Galería de Imágenes del Vehículo',  // Título visible
        'vehicle_gallery_meta_box_callback', // Función de renderizado
        array('candidato','mejorcoche'),                               // Cambia por tu CPT (ej. 'coche_del_ano') si procede
        'normal',                            // Contexto
        'high'                               // Prioridad
    );
}
add_action('add_meta_boxes', 'vehicle_gallery_add_meta_box');

/**
 * 2. Renderizar el contenido HTML dentro del Meta Box
 */
function vehicle_gallery_meta_box_callback($post) {
    // Añadir nonce por seguridad
    wp_nonce_field('vehicle_gallery_save_meta_box', 'vehicle_gallery_nonce');

    // Recuperar las IDs de las imágenes guardadas previamente
    $chiha_gallery_ids = get_post_meta($post->ID, '_vehicle_gallery_ids', true);
    $images = $chiha_gallery_ids ? explode(',', $chiha_gallery_ids) : array();
    ?>
    <div class="vehicle-gallery-wrapper">
        <ul id="vehicle-gallery-list" style="display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 15px; list-style: none; padding: 0;">
            <?php
            if (!empty($images)) {
                foreach ($images as $attachment_id) {
                    $img_url = wp_get_attachment_image_url($attachment_id, 'thumbnail');


                    $re = '/http(.+?)\\/wp-content/m';
                    $subst = '';
                    $img_url = '/wp-content'.preg_replace($re, $subst, $img_url);


                    if ($img_url) {
                        echo '<li class="gallery-item" data-id="' . esc_attr($attachment_id) . '" style="position: relative; width: 80px; height: 80px; border: 1px solid #ccd0d4; border-radius: 4px; overflow: hidden; background: #f1f1f1;">
                                <img src="' . esc_url($img_url) . '" style="width: 100%; height: 100%; object-fit: cover;">
                                <button type="button" class="remove-image" style="position: absolute; top: 2px; right: 2px; background: rgba(0,0,0,0.6); color: #fff; border: none; border-radius: 50%; width: 20px; height: 20px; font-size: 10px; cursor: pointer;">&times;</button>
                              </li>';
                    }
                }
            }
            ?>
        </ul>

        <input type="hidden" id="vehicle_gallery_ids" name="vehicle_gallery_ids" value="<?php echo esc_attr($chiha_gallery_ids); ?>">

        <button type="button" id="vehicle_upload_gallery_btn" class="button button-secondary">Añadir / Gestionar Imágenes</button>
    </div>

    <!-- Script de administración para manejar el Media Uploader de WP -->
    <script>
    jQuery(document).ready(function($){
        var file_frame;

        $('#vehicle_upload_gallery_btn').on('click', function(e) {
            e.preventDefault();

            if (file_frame) {
                file_frame.open();
                return;
            }

            file_frame = wp.media.frames.file_frame = wp.media({
                title: 'Seleccionar imágenes para la galería',
                button: { text: 'Añadir a la galería' },
                multiple: true
            });

            file_frame.on('select', function() {
                var selection = file_frame.state().get('selection');
                var ids = [];

                $('#vehicle-gallery-list').empty();

                selection.each(function(attachment) {
                    attachment = attachment.toJSON();
                    ids.push(attachment.id);

                    var thumbUrl = attachment.sizes && attachment.sizes.thumbnail ? attachment.sizes.thumbnail.url : attachment.url;

                    $('#vehicle-gallery-list').append(
                        '<li class="gallery-item" data-id="' + attachment.id + '" style="position: relative; width: 80px; height: 80px; border: 1px solid #ccd0d4; border-radius: 4px; overflow: hidden; background: #f1f1f1;">' +
                            '<img src="' + thumbUrl + '" style="width: 100%; height: 100%; object-fit: cover;">' +
                            '<button type="button" class="remove-image" style="position: absolute; top: 2px; right: 2px; background: rgba(0,0,0,0.6); color: #fff; border: none; border-radius: 50%; width: 20px; height: 20px; font-size: 10px; cursor: pointer;">&times;</button>' +
                        '</li>'
                    );
                });

                $('#vehicle_gallery_ids').val(ids.join(','));
            });

            file_frame.open();
        });

        // Eliminar imagen individual de la lista
        $(document).on('click', '.remove-image', function(e) {
            e.preventDefault();
            $(this).closest('li').remove();

            var ids = [];
            $('#vehicle-gallery-list .gallery-item').each(function() {
                ids.push($(this).data('id'));
            });
            $('#vehicle_gallery_ids').val(ids.join(','));
        });
    });
    </script>
    <?php
}

/**
 * 3. Guardar los datos del Meta Box
 */
function vehicle_gallery_save_meta_box($post_id) {
    // Verificaciones de seguridad (nonce, autosave, permisos)
    if (!isset($_POST['vehicle_gallery_nonce']) || !wp_verify_nonce($_POST['vehicle_gallery_nonce'], 'vehicle_gallery_save_meta_box')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    // Sanitizar y guardar las IDs separadas por comas
    if (isset($_POST['vehicle_gallery_ids'])) {
        $sanitized_ids = sanitize_text_field($_POST['vehicle_gallery_ids']);
        update_post_meta($post_id, '_vehicle_gallery_ids', $sanitized_ids);
    }
}
add_action('save_post', 'vehicle_gallery_save_meta_box');
