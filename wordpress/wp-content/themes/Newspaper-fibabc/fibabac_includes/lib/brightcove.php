<?php

class BrightcoveClient {

    protected $clientId;
    protected $clientSecret;

    protected $oauthEndpoint;
    protected $analyticsEndpoint;

    public function __construct($oauthEndpoint, $analyticsEndpoint, $clientId, $clientSecret)
    {
        $this->oauthEndpoint = $oauthEndpoint;
        $this->analyticsEndpoint = $analyticsEndpoint;

        $this->clientId = $clientId;
        $this->clientSecret = $clientSecret;
    }

    protected function createCurlHandle($url, $method = 'POST', $token = null) {
        $ch = curl_init();

        if($method === 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
        }
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_HEADER, "Content-Type: application/json");
        curl_setopt($ch, CURLOPT_USERPWD, $this->clientId.':'.$this->clientSecret);

        if($token !== null) {
            curl_setopt($ch, CURLOPT_HTTPHEADER, array('Authorization: Bearer ' . $token));
        }

        return $ch;
    }

    protected function isValidResponseCode($info) {

        if(empty($info) || false === isset($info['http_code'])) {
            return false;
        }

        return $info['http_code'] >= 200 && $info['http_code'] < 300;
    }


    public function createAccessToken() {
        $url = $this->oauthEndpoint . '/access_token?grant_type=client_credentials';

        $ch = $this->createCurlHandle($url);

        $output = curl_exec($ch);
        $info = curl_getinfo($ch);

        curl_close($ch);

        if(false === $this->isValidResponseCode($info)) {
            ChromePhp::error('No se pudo obtener el access token de BC. Error. ' . $info['http_code']);
            return false;
        }

        $json = json_decode($output, true);

        return $json['access_token'];
    }

    public function getVideoViews($accountId, $videoId, $accessToken) {
        $url = $this->analyticsEndpoint . '/alltime/accounts/' . $accountId . '/videos/' . $videoId;

        $ch = $this->createCurlHandle($url, 'GET', $accessToken);

        $output = curl_exec($ch);
        $info = curl_getinfo($ch);

        curl_close($ch);

        if(false === $this->isValidResponseCode($info)) {
            ChromePhp::error('No se pudo obtener el número de reproducciones del video (' . $videoId . '). Error. ' . $info['http_code']);
            return false;
        }

        $json = json_decode($output, true);

        return $json['alltime_video_views'];
    }
}

$bc_client = new BrightcoveClient(
    $config['brightcove']['oauth-endpoint'],
    $config['brightcove']['analytics-endpoint'],
    $config['brightcove']['client-id'],
    $config['brightcove']['client-secret']
);