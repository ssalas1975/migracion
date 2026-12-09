<?php

const FIBABC_API_NAMESPACE = 'fibabc/v1';

function response($status, $payload) {

    $responseBody = array(
        'status' => $status,
        'payload' => $payload
    );

    return $responseBody;
}

function register_routes() {

    $video_views_definition = array(
        'methods' => 'POST',
        'callback' => 'get_video_views',
        'args' => array(
            'id' => array(
                'validate_callback' => function($param, $request, $key) {
                    return false === empty($param) && is_numeric($param);
                }
            )
        )
    );

    register_rest_route(FIBABC_API_NAMESPACE, '/content/video_views', $video_views_definition);
}

function get_video_views(WP_REST_Request $request) {
    global $bc_client;
    global $config;

    $id = $request->get_param('id');
    $bc_account = $config['brightcove']['account-id'];

    $accessToken = $bc_client->createAccessToken();

    $views = $bc_client->getVideoViews($bc_account, $id, $accessToken);

    $response = null;

    if(is_numeric($views)) {
        wp_send_json(response('success', array('views' => $views)));
    }

    wp_send_json(response('error', array()));

}

add_action('rest_api_init', 'register_routes');
