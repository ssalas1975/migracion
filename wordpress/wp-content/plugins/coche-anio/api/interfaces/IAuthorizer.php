<?php

require_once('IAuthResult.php');

interface IAuthorizer
{
    function login(): IAuthResult;
}
