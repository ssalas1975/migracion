<?php

/**
 * Clase para la interaccion con el api de HC
 *
 * @author afernandezg
 */

class HConcursosHelper {
    private $concursoId;
    private $concursoURL;
    private $concursoCategories;

    /**
     * Constructor de la clase
     */
    public function __construct() {
        $this->concursoId = get_option('show_id_concurso_hc');
        $this->concursoURL = get_option('show_url_concurso_hc');
        $strInfoCategories = get_option('show_hc_categories');
        $this->concursoCategories = json_decode(htmlspecialchars_decode($strInfoCategories), true);
    }

    public function setConcursoId($concursoId) {
        $this->concursoId = $concursoId;
    }
    public function setConcursoUrl($concursoURL) {
        $this->concursoURL = $concursoURL;
    }
    public function setConcursoCategories($concursoCategories) {
        $this->concursoCategories = $concursoCategories;
    }

    /**
     * LLamada al api de HC
     * @param string $urlEndPoint
     * @param string $method
     * @param (json_encoded string) $params
     *
     * @return FALSE or JSON
     */
    public function callHC($urlEndPoint, $method , $params) {

        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => $this->concursoURL . $urlEndPoint,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_SSL_VERIFYPEER => FALSE,
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_POSTFIELDS => $params
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        if(!empty($err)){
            $json = false;
        }else{
            $json = json_decode($response, true);
        }
        return $json;
    }

    public function getHCMasVotados($postTypeName) {

        $concursoId = $this->concursoId;
        $categoryId = $this->concursoCategories[$postTypeName];

        $urlEndPoint = 'concurso/json/'.$concursoId.'/'.$categoryId.'/candidates/ranking';

        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => $this->concursoURL . $urlEndPoint,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_SSL_VERIFYPEER => FALSE,
            CURLOPT_CUSTOMREQUEST => 'GET'
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        if(!empty($err)){
            $json = false;
        }else{
            $json = json_decode($response, true);
        }
        return $json;
    }

    public function getAllHCMasVotados(){
        $concursoId = $this->concursoId;

        $urlEndPoint = 'concurso/json/'.$concursoId.'/id_category/candidates/ranking';

        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => $this->concursoURL . $urlEndPoint,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_SSL_VERIFYPEER => FALSE,
            CURLOPT_CUSTOMREQUEST => 'GET'
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        if(!empty($err)){
            $json = false;
        }else{
            $json = json_decode($response, true);
        }
        return $json;
    }
}
