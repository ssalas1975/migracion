<?php


function switch_post_cpt( int $post_id, string $new_post_type) {

    // 1. Validaciones
    $post = get_post( $post_id );

    // 2. Cambiar post_type en la BD
    $result = wp_update_post( array(
        'ID'         => $post_id,
        'post_type'  => $new_post_type,
        'post_status' => $post->post_status,
    ) );

    if ( is_wp_error( $result ) ) {
        return $result;
    }

    // 3. Mapear taxonomías
    // if ( ! empty( $taxonomy_map ) ) {
    //     foreach ( $taxonomy_map as $old_tax => $new_tax ) {
    //         if ( ! taxonomy_exists( $new_tax ) ) {
    //             continue;
    //         }

    //         $terms = wp_get_object_terms( $post_id, $old_tax, [ 'fields' => 'ids' ] );
    //         if ( ! is_wp_error( $terms ) && ! empty( $terms ) ) {
    //             wp_set_object_terms( $post_id, $terms, $new_tax, true );
    //             wp_set_object_terms( $post_id, [], $old_tax );
    //         }
    //     }
    // }

    // 4. Actualizar permalinks
    $this_rewrite_rules = (array) get_option( 'rewrite_rules' );
    if ( ! empty( $this_rewrite_rules ) ) {
        flush_rewrite_rules();
    }

    // 5. Limpiar caché
    wp_cache_delete( $post_id, 'posts' );
    wp_cache_delete( $post_id, 'post_meta' );
    clean_post_cache( $post_id );

    // 6. Hooks
    do_action( 'switched_post_cpt', $post_id, $new_post_type, $old_post_type );
    do_action( 'switched_post_cpt_from_' . $old_post_type, $post_id, $new_post_type );
    do_action( 'switched_post_cpt_to_' . $new_post_type, $post_id, $old_post_type );

    return array(
        'post_id'       => $post_id,
        'old_post_type' => $old_post_type,
        'new_post_type' => $new_post_type,
    );
}


/**
 * Cambia el CPT de múltiples posts a la vez.
 *
 * @param array  $post_ids       Array con los IDs de los posts.
 * @param string $from_cpt       El CPT actual (ej: 'mejordisenohistorico').
 * @param string $to_cpt         El nuevo CPT (ej: 'mejorcochehistorico').
 * @param array  $taxonomy_map   (Opcional) Mapeo de taxonomías [vieja => nueva].
 * @return array                 Array con los resultados por cada ID.
 */
function bulk_change_post_cpt( array $post_ids, string $to_cpt ) {
    $results = array();
    echo 'Comenzamos la conversión';
    foreach ( $post_ids as $post_id ) {
        // Llamamos a la función anterior que hace el cambio real
        $result = switch_post_cpt( $post_id, $to_cpt );

        // Guardamos el resultado (éxito o error)
        $results[ $post_id ] = $result;
    }

    return $results;
}





/**
 * Script para cambiar CPT de 'mejordisenohistorico' a 'mejorcochehistorico'.
 *
 * 1. Busca todos los posts existentes en 'mejordisenohistorico'.
 * 2. Ejecuta el cambio en bloque.
 * 3. Devuelve un resumen.
 */

// 1. Obtener los IDs de todos los posts del CPT origen
// 'fields' => 'ids' es muy eficiente para obtener solo los IDs sin cargar contenido completo.
$posts_to_convert = get_posts( array(
    'post_type'      => 'mejordisenohistorio',
    'posts_per_page' => -1, // Trae todos
    'fields'         => 'ids',
    'post_status'    => 'any',
) );

if ( empty( $posts_to_convert ) ) {
    echo 'No se encontraron posts para convertir.';
    return;
}

// echo 'LISTADO';
// var_dump($posts_to_convert);

// 2. Mapeo de taxonomías (si hay alguna específica que quieras migrar)
// Si 'mi_taxo' existía en el CPT de diseño y 'categorias' en el de coche,
// aquí defines la relación.
// $taxonomy_map = [
//     'mi_taxo_de_diseno' => 'categorias_de_coche',
//     'etiquetas_historia' => 'etiquetas_coche',
// ];

// 3. Ejecutar el cambio masivo
$results = bulk_change_post_cpt( $posts_to_convert, 'mejorcochehistorico' );

// // 4. Resumen de la operación
// $converted_count = count( array_filter( $results, function( $r ) {
//     return ! is_wp_error( $r ) && is_array( $r );
// } ) );

// echo "Proceso completado. ";
// printf( "%d posts han sido convertidos de 'mejordisenohistorio' a 'mejorcochehistorico'.<br>", $converted_count );

// // Para ver errores (opcional):
// $failed_ids = array_keys( array_filter( $results, function( $r ) {
//     return is_wp_error( $r );
// } ) );

// if ( ! empty( $failed_ids ) ) {
//     echo '<small>Errores en los posts: ' . implode( ', ', $failed_ids ) . '</small>';
// }
