<?php

/**
 * This class implements the IAuthResult interface
 */
class AuthResult implements IAuthResult
{

    public $token;
    public $user_id;

    function __construct($token,$user_id)
    {
        $this->token = $token;
        $this->user_id = $user_id;
    }

    function  getToken(): string
    {
        return $this->token;
    }

    function  getUserId(): string
    {
        return $this->user_id;
    }

}
