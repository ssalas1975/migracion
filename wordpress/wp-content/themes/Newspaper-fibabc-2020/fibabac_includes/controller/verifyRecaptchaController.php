<?php
//https://agil.vocento.com/browse/ABCFIB-171
//Validar reCaptcha de Google mostrado en detalles de videos para votaciones

$token = stripslashes($_POST["response"]);
$response = array('success' => false);
if(!empty($token)){
    $url = 'https://www.google.com/recaptcha/api/siteverify';
    $data = array(
        'secret' => '6Let46YUAAAAAJOEWsLHULAiSq8o4OPvb2rKj6yB',
        'response' => $token
    );
    $options = array(
        'http' => array(
            'method' => 'POST',
            'content' => http_build_query($data)
        )
    );
    $context = stream_context_create($options);
    $verify = file_get_contents($url, false, $context);
    $captcha_success = json_decode($verify);
    if (isset($captcha_success->success)) {
        $response = array('success' => $captcha_success->success);
    }
}
echo json_encode($response);
