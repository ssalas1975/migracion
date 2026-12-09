<?php

/**
 * Clase para la interaccion con el api de BC
 *
 * @author jvortiz
 */

class BrightCoveHelper {
    private $clientId = '';
    private $clientSecret = '';
    private $accountId = '';
    private $authString = '';
    private $tags = [];
    private $request = 'https://oauth.brightcove.com/v3/access_token?grant_type=client_credentials';
    private $logPath = '';
    
    /**
     * @var Router 
     */
    private $router;
    
    private $host;

    /**
     * Constructor de la clase
     * @param string $clientId
     * @param string $clientSecret
     * @param [] $tags Etiquetas con las que se subirán los videos
     */
    //public function __construct($tags, $url, $env = 'dts') {
    public function __construct($tags, $url, $env = 'prod') {
        if ('prod' === $env) {
            $clientId = '48fc7ede-ae21-4f6c-b5ac-d71ff0a65c98';
            $clientSecret = 'LciYs1mIiupDVxGvf9_mqjm3kz9zfJZERyXIv6Mf2U8gXYXwL3cAM-sBFHTjb8GJ2GNANpI3PxVk4VYmASkeZA';
            $accountId = '55814260001';
        } else {
            $clientId = 'cdc5c62f-ab91-4c3a-8162-461499ee4b9e';
            $clientSecret = 'TegUay6X7VR11CjAGdFSAioiWs6aWpiXODjvNzZByYHGwO0L1pW95LCgUhuFpEcr7EMIwQptjTjkD4m3QMRr8A';
            $accountId = '703745716001';
        }

        $this->clientId = $clientId;
        $this->clientSecret = $clientSecret;
        $this->accountId = $accountId;
        $this->tags = $tags;
        $this->authString = "{$clientId}:{$clientSecret}";
        $this->logPath = $url.'brightcove.log';
    }

    public function callback( $response = true) {
        //return "//supersanos.neosistec.com/familia/supersanos/concurso/video/remove";
        return '';
    }
    
    public function setRouter($router) {
        $this->router = $router;
    }
    public function setHost($host) {
        $this->host = $host;
    }

    public function getAccountId() {
        return $this->accountId;
    }

    /**
     * Obtiene informacion de un video
     * @param string $videoId Identificador del video
     * @return string JSON con la informacion del video
     */
    public function getVideo($videoId) {
        $accessToken = $this->getAccessToken();
        if (!$accessToken) {
            return false;
        }

        $request = [
            'url' => "https://cms.api.brightcove.com/v1/accounts/{$this->accountId}/videos/{$videoId}",
            'method' => 'GET',
            'fields' => []
        ];

        return $this->doRequest($accessToken, $request);
    }

    /**
     * Obtiene el token para hacer peticiones al api
     * @return string AccessToken
     */
    private function getAccessToken() {
        $ch = curl_init($this->request);
        curl_setopt_array($ch, array(
            CURLOPT_POST => TRUE,
            CURLOPT_RETURNTRANSFER => TRUE,
            CURLOPT_SSL_VERIFYPEER => FALSE,
            CURLOPT_USERPWD => $this->authString,
            CURLOPT_HTTPHEADER => array(
                'Content-type: application/x-www-form-urlencoded',
            ),
            CURLOPT_POSTFIELDS => []
        ));
        $response = curl_exec($ch);
        curl_close($ch);
        // Check for errors
        if ($response === FALSE) {
            return false;
        }
        // Decode the response
        $responseData = json_decode($response, TRUE);
        return $responseData["access_token"];
    }

    /**
     * Sube un nuevo video a BC
     * @param string $videoId Identificador del video en base de datos
     * @param [] $meta Datos del video (name, shortDescription, ...)
     */
    public function createVideo($videoId, $meta = array()) {
        // Obtener Access Token para llamadas por CURL
        $accessToken = $this->getAccessToken();
        if (!$accessToken) {
            file_put_contents($this->logPath, "No AccessToken", FILE_APPEND);
            return false;
        }

        $unwanted_array = array(
            'Š'=>'S', 'š'=>'s', 'Ž'=>'Z', 'ž'=>'z', 'À'=>'A', 'Á'=>'A', 'Â'=>'A', 'Ã'=>'A', 'Ä'=>'A', 'Å'=>'A', 'Æ'=>'A', 'Ç'=>'C', 'È'=>'E', 'É'=>'E',
            'Ê'=>'E', 'Ë'=>'E', 'Ì'=>'I', 'Í'=>'I', 'Î'=>'I', 'Ï'=>'I', 'Ñ'=>'N', 'Ò'=>'O', 'Ó'=>'O', 'Ô'=>'O', 'Õ'=>'O', 'Ö'=>'O', 'Ø'=>'O', 'Ù'=>'U',
            'Ú'=>'U', 'Û'=>'U', 'Ü'=>'U', 'Ý'=>'Y', 'Þ'=>'B', 'ß'=>'Ss', 'à'=>'a', 'á'=>'a', 'â'=>'a', 'ã'=>'a', 'ä'=>'a', 'å'=>'a', 'æ'=>'a', 'ç'=>'c',
            'è'=>'e', 'é'=>'e', 'ê'=>'e', 'ë'=>'e', 'ì'=>'i', 'í'=>'i', 'î'=>'i', 'ï'=>'i', 'ð'=>'o', 'ñ'=>'n', 'ò'=>'o', 'ó'=>'o', 'ô'=>'o', 'õ'=>'o',
            'ö'=>'o', 'ø'=>'o', 'ù'=>'u', 'ú'=>'u', 'û'=>'u', 'ý'=>'y', 'þ'=>'b', 'ÿ'=>'y'
        );

        // Datos del vídeo como name, descripcion y tags
        $video = [];
        $datetime = new \DateTime();
        setlocale(LC_ALL, 'en_GB');
        foreach ($meta as $key => $value) { 
            $tmpString = utf8_encode( iconv('UTF-8', 'ISO-8859-1//TRANSLIT//IGNORE', $value) );
            $tmpString = str_replace('"', "", $tmpString);
            $tmpString = str_replace("'", "", $tmpString);
            $video[$key] = $str = strtr( $tmpString, $unwanted_array ); 
        }
       
        $video['schedule'] = [
            'starts_at' => $datetime->format('c')
        ];
        
        $video['tags'] = $this->tags;

        $requestCms = [
            'url' => "https://cms.api.brightcove.com/v1/accounts/{$this->accountId}/videos",
            'method' => 'POST',
            'fields' => json_encode($video)
        ];

        // Llamada al api de CMS para crear el vídeo
        $cmsResponse = $this->doRequest($accessToken, $requestCms);
        $cmsData = json_decode($cmsResponse, true);

        // Comprobamos si se ha creado el video correctamente, sino, devolvemos un error
        if (!$cmsData || !isset($cmsData['id'])) {
            error_log('cmsResponse => ' . $cmsResponse);
//            file_put_contents($this->logPath, $cmsResponse, FILE_APPEND);
            return false;
        }
        
        $fields = [
            'master' => [
                'url' => $videoId
            ],
            'callbacks' => [
                $this->host . $this->callback()
            ]
        ];

        $requestIngest = [
            'url' => "https://ingest.api.brightcove.com/v1/accounts/{$this->accountId}/videos/{$cmsData['id']}/ingest-requests",
            'method' => 'POST',
            'fields' => json_encode($fields)
        ];

        // Llamada al api de Ingest para subir el vídeo
        $ingestResponse = $this->doRequest($accessToken, $requestIngest);

//        file_put_contents($this->logPath, $ingestResponse, FILE_APPEND);
        $ingestData = json_decode($ingestResponse, true);

//        echo '<!-- INGEST-DATA:';
//        var_dump($requestIngest);
//        var_dump($ingestData);
//        echo ' -->';

        if (isset($ingestData['id'])) {
            return $cmsData['id'];
        } else {
            return false;
        }
    }
    
    /**
     * Hace una peticion al api con el Access Token indicado
     * @param string $accessToken Access Token
     * @param array $request Parametros necesarios para la peticion (url, method, fields)
     * @return string JSON con la respuesta
     */
    private function doRequest($accessToken, $request) {
        $ch = curl_init($request['url']);
        curl_setopt_array($ch, array(
            CURLOPT_CUSTOMREQUEST => $request['method'],
            CURLOPT_RETURNTRANSFER => TRUE,
            CURLOPT_SSL_VERIFYPEER => FALSE,
            CURLOPT_HTTPHEADER => array(
                'Content-type: application/json',
                "Authorization: Bearer {$accessToken}",
            ),
            CURLOPT_POSTFIELDS => $request['fields']
        ));
                
        $response = curl_exec($ch);

//        echo '<!-- RESPONSE DE doRequest';
//        var_dump($response);
//        echo ' -->';

        //file_put_contents($this->logPath, print_r($response, true), FILE_APPEND);

        curl_close($ch);

        return $response;
    }

    public function getAnalyticsBC ($videoId, $limit = 1)
    {
        // Obtener Access Token para llamadas por CURL
        $accessToken = $this->getAccessToken();
        if (!$accessToken) {
            file_put_contents($this->logPath, "No AccessToken", FILE_APPEND);
            return false;
        }

        // Llamada al api de CMS para extraer la analítica del vídeo
        $requestAnalytic = [
            'url' => "https://analytics.api.brightcove.com/v1/data?accounts={$this->accountId}&dimensions=video&limit={$limit}&from=alltime&fields=video&sort=-video_view&where=video=={$videoId}",
            'method' => 'GET',
            'fields' => ''
        ];
//        var_dump('<pre>',$requestAnalytic,'</pre>');
        $cmsResponse = $this->doRequest($accessToken, $requestAnalytic);
        return json_decode($cmsResponse, true);
    }

    public function updateVideo ($videoId, $state) {
        // Obtener Access Token para llamadas por CURL
        $accessToken = $this->getAccessToken();
        if (!$accessToken) {
            file_put_contents($this->logPath, "No AccessToken", FILE_APPEND);
            return false;
        }

        // Llamada al api de BC para actualizar el vídeo
        $parameters = array(
            'state' => $state
        );

        $requestUpdate = [
            'url' => "https://cms.api.brightcove.com/v1/accounts/{$this->accountId}/videos/{$videoId}",
            'method' => 'PATCH',
            'fields' => json_encode($parameters)
        ];
        //var_dump($requestUpdate);
        $cmsResponse = $this->doRequest($accessToken, $requestUpdate);
        return json_decode($cmsResponse, true);
    }
}
