<?php

include_once(plugin_dir_path(__FILE__) . '../api/interfaces/IVoteResult.php');
include_once(plugin_dir_path(__FILE__) . '../api/implementations/VoteResult.php');
include_once(plugin_dir_path(__FILE__) . '../api/interfaces/IAuthResult.php');
include_once(plugin_dir_path(__FILE__) . '../api/implementations/AuthResult.php');

class GECAPI
{

    private $_APIBASE;

    public function __construct()
    {
        $this->_APIBASE = get_option('vcsc_url_api_gce');
    }

    /**
     * Makes a /can-vote request
     */
    function canVote($uid, $contest): IVoteResult
    {
        $result = json_decode($this->get("contest/can-vote/$contest/$uid"));
        if($result->code == 200 && $result->message == "OK"){
            return new VoteResult(true, "");
        }

        return new VoteResult(false, $result->message);
    }

    /**
     * Makes a /vote request
     */
    function vote($participant, $contest, $candidate): IVoteResult
    {
        $result = json_decode($this->post("contest/modelo/vote/", json_encode(array('contest' => $contest, 'user' => $participant->extra->gecData->user_id, 'catid' => $candidate, 'token' => $participant->extra->gigyaData->UID, 'subjetive' => 0 ))));
        if($result->code == 200 && $result->message == "OK"){
            return new VoteResult(true, "");
        }

        return new VoteResult(false, $result->message);
    }

    /**
     * Makes login against API
     */
    function login($uid, $email, $nickname): IAuthResult{
        $result = json_decode($this->post("contest/login", json_encode(array('UID' => $uid, 'email' => $email, 'nickname' => $nickname  ))));
        if($result){
            return new AuthResult($result->token,$result->user->id);
        }
        return new AuthResult();
    }


    /**
     * Appends base domain to endpoint
     */
    private  function composeFinalURL($endpoint)
    {
        return $this->_APIBASE . $endpoint;
    }


    /**
     * Creates new request with common properties
     */
    private function createRequest($endpoint)
    {
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $this->composeFinalURL($endpoint));
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        return $curl;
    }


    /**
     * Creates POST request
     */
    public  function post($endpoint, $body)
    {
        $curl = $this->createRequest($endpoint);
        curl_setopt($curl, CURLOPT_POST, 1);
        curl_setopt($curl, CURLOPT_POSTFIELDS, $body);
        $result = curl_exec($curl);
        curl_close($curl);
        return $result;
    }

    /**
     * Creates GET request
     */
    public  function get($endpoint)
    {
        $curl = $this->createRequest($endpoint);
        $result = curl_exec($curl);
        curl_close($curl);
        return $result;
    }
}
