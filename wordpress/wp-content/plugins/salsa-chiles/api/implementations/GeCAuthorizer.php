<?php

include_once(plugin_dir_path(__FILE__) . '../interfaces/IAuthResult.php');
include_once(plugin_dir_path(__FILE__) . '../interfaces/IAuthorizer.php');
include_once(plugin_dir_path(__FILE__) . '../../gec/GECAPI.php');

/**
 * Checks against GeC API
 */
class GeCAuthorizer implements IAuthorizer
{

    private $api;
    private $uid;
    private $email;
    private $nickname;

    public function __construct($uid, $email, $nickname)
    {
        $this->api = new GECAPI();
        $this->uid = $uid;
        $this->email = $email;
        $this->nickname = $nickname;
    }

    public function login(): IAuthResult
    {
        $result  = $this->api->login($this->uid, $this->email, $this->nickname);
        return $result;
    }
}
