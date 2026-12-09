<?php

$baseUrl = 'https://video-upload-manager.srv.vocento.in';

/**
 * {
        "methodeId": "",
        "edition": "",
        "link": "",
        "scheduleEndsDate": "",
        "scheduleStartsDate": "",
        "paywallMeter": true,
        "paywallExtra": false,
        "author": "",
        "sourceName": "brightcove",
        "name": "Prueba video FibABC",
        "descriptionLong": "",
        "descriptionShort": "",
        "createdDate": "",
        "tags": ["X:no_publicar"],
        "updatedDate": "",
        "origin": "Otros",
        "referenceId": "",
        "accountName": "dts",
        "topics": [],
        "thumbnail": "",
        "poster": "",
        "active": false,
        "economics": true,
        "videoProviderId": "",
        "publishedDate": ""
    }
 */
$fullRequestBodyBlueprint = [
    'methodeId' => '',
    'edition' => '',
    'link' => '',
    'scheduleEndsDate' => '',
    'scheduleStartsDate' => '',
    'paywallMeter' => true,
    'paywallExtra' => false,
    'author' => '',
    'sourceName' => 'brightcove',
    'name' => '',
    'descriptionLong' => '',
    'descriptionShort' => '',
    'createdDate' => '',
    'tags' => ['X:no_publicar'],
    'updatedDate' => '',
    'origin' => 'Otros', // De momento se usa siempre este
    'referenceId' => '',
    'accountName' => 'dts',
    'topics' => [],
    'thumbnail' => '',
    'poster' => '',
    'active' => false,
    'economics' => true,
    'videoProviderId' => '',
    'publishedDate' => ''
];

$endpointMetadata = [
    'create' => [
        'url' => $baseUrl.'/video/create',
        'method' => 'POST',
        'body_blueprint' => $fullRequestBodyBlueprint
    ],
];

function video_client_request($url, $body, $method) {


    ChromePhp::log('Enviando peticion video-service...');
    ChromePhp::log('URL: ' . $url);
    ChromePhp::log('Body: ' . json_encode($body, JSON_PRETTY_PRINT));

    $curl = curl_init();

    $stringifiedBody = json_encode($body);

    curl_setopt_array($curl, array(
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_CUSTOMREQUEST => $method,
        CURLOPT_POSTFIELDS => $stringifiedBody,
        CURLOPT_SSL_VERIFYPEER => false,
    ));

    $response = curl_exec($curl);
    $err = curl_error($curl);

    ChromePhp::log('Petición enviada.');
    ChromePhp::log('Response content:');
    ChromePhp::log($response);
    ChromePhp::log('cURL error:');
    ChromePhp::log($err);

    curl_close($curl);

    if ($err) {
        throw new \Exception('cURL error: ' . $err);
    }

    return json_decode($response, true);
}

function video_client_create_video($video_title) {
    global $endpointMetadata;

    $endpoint = $endpointMetadata['create'];

    $body = $endpoint['body_blueprint'];
    $body['name'] = $video_title;

    return video_client_request($endpoint['url'], $body, $endpoint['method']);
}
$response = video_client_create_video('prueba-fibabc'.time());
