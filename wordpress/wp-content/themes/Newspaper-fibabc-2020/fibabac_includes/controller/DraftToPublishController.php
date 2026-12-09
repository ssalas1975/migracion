<?php
/**
 * @param WP_Post $post
 * @return array
 */

function on_draft_publish_post($post) {
    // Controlamos el cambio de estado de un post de draft a publicado
    $state = 'ACTIVE';
    $videoId = get_post_meta($post->ID, 'brightcove_id', TRUE);
    updateVideo($videoId, $state);
    //comprobar si está dado de alta en HC
    $candidatoId = get_post_meta($post->ID, 'candidato_id', TRUE);
    if(empty($candidatoId)){
        $response = manageHCModelo($post->ID, false, true);
        if( (isset($response['code'])) && (!empty($response['code'])) && ($response['code'] == 200) && (!empty($response['message']['candidateId'])) && ($response['message']['action'] == "insert") ){
            $newConcursoId = $response['message']['candidateId'];
            update_post_meta($post->ID, 'candidato_id', $newConcursoId);
            enviarMailAutorSeleccionado($post->ID);
        }
    }else{
        manageHCModelo($post->ID, $candidatoId, true);
//        enviarMailAutorSeleccionado($post->ID);
    }
}
add_action('draft_to_publish', 'on_draft_publish_post', 10, 1);

function on_publish_draft_post($post) {
    // Controlamos el cambio de estado de un post de publicado a draft
    $state = 'INACTIVE';
    $videoId = get_post_meta($post->ID, 'brightcove_id', TRUE);
    updateVideo($videoId, $state);
    $candidatoId = get_post_meta($post->ID, 'candidato_id', TRUE);
    if(!empty($candidatoId)){
        manageHCModelo($post->ID, $candidatoId, false);
    }
}
add_action('publish_to_draft', 'on_publish_draft_post', 10, 1);