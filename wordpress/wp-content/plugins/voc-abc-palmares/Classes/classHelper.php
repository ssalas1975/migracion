<?php

class classHelper
{
    public function export_post_palamares()
    {
        $args = array(
            'posts_per_page' => -1,
            'post_type' => 'palmares',
            'post_status' => 'publish',
            // 'post__in' => array( 3053 ),
            // 'meta_query' => array(
            //     'relation' => 'AND',
            //     array(
            //         'key' => 'es_ganador',
            //         'value' => 1,
            //         'compare' => '='
            //     )
            // )
        );

        $query = new WP_Query($args);
        $jsonFile = [];
        if ($query->have_posts()) {
            while ($query->have_posts()) {
                $query->the_post();
                $postId = get_the_ID();
                $jsonPost['post'] =  get_post($postId);
                $jsonPost['postmeta'] = get_post_meta($postId);
                array_push($jsonFile, $jsonPost);
            }

            wp_reset_postdata();
            return wp_json_encode($jsonFile);
        }
    }

    public function import_palmares($importJsonContent)
    {
        $jsonData = sanitize_text_field(wp_unslash($importJsonContent));
        $jsonData = json_decode($jsonData, true);
        foreach ($jsonData as $data) {
            if (!get_page_by_title($data['post']['post_title'], 'OBJECT', 'post')) {
                unset($data['post']['ID']);
                $postId = wp_insert_post($data['post'], true);
                $this->insertPostMeta($data['postmeta'], $postId);
            }
        }
    }


    public function insertPostMeta($postmeta, $postId)
    {
        foreach ($postmeta as $clave => $valor) {
            switch ($clave) {
                case 'visualizaciones':
                    $visualizaciones = $valor[0];
                    break;
                case 'texto_pastilla':
                    $texto_pastilla = $valor[0];
                    break;
                case 'generos':
                    $generos = $valor[0];
                    break;
                case 'nombre_video':
                    $nombre_video = $valor[0];
                    break;
                case 'es_persona':
                    $es_persona = $valor[0];
                    break;
                case 'mostrar_claqueta':
                    $mostrar_claqueta = $valor[0];
                    break;
                case 'es_anio_concursofinalista':
                    $anio_concurso = $valor[0];
                    break;
                case 'nombre_director':
                    $nombre_director = $valor[0];
                    break;
                case 'duracion_seg':
                    $duracion_seg = $valor[0];
                    break;
                case 'duracion':
                    $duracion = $valor[0];
                    break;
                case 'enlace_video':
                    $enlace_video = $valor[0];
                    break;
                case 'titulo_premios_obtenidos':
                    $titulo_premios_obtenidos = $valor[0];
                    break;
                case 'tipo_concurso_palmares':
                    $tipo_concurso_palmares = $valor[0];
                    break;
                case 'es_ganador':
                    $es_ganador = $valor[0];
                    break;
                case 'titulo_del_premio_combo':
                    $titulo_del_premio_combo = $valor[0];
                    break;
                case 'tipo_concurso_finalistas':
                    $tipo_concurso_finalistas = $valor[0];
                    break;
                case 'es_finalista':
                    $es_finalista = $valor[0];
                    break;
                default:
                    update_post_meta($postId, $clave, $valor[0]);
                    break;
            }

            $fieldData = array(
                'es_finalista' => $es_finalista,
                'tipo_concurso_finalistas' => $tipo_concurso_finalistas,
                'titulo_del_premio_combo' => $titulo_del_premio_combo,
                'es_ganador' => $es_ganador,
                'tipo_concurso_palmares' => $tipo_concurso_palmares,
                'titulo_premios_obtenidos' => $titulo_premios_obtenidos,
                'enlace_video' => $enlace_video,
                'duracion' => $duracion,
                'duracion_seg' => $duracion_seg,
                'nombre_director' => $nombre_director,
                'anio_concurso' => $anio_concurso,
                'mostrar_claqueta' => $mostrar_claqueta,
                'es_persona' => $es_persona,
                'nombre_video' => $nombre_video,
                'generos' => $generos,
                'texto_pastilla' => $texto_pastilla,
                'visualizaciones' => $visualizaciones,
            );

            CFS()->save($fieldData, ['ID' => $postId]);
        }
    }
}
