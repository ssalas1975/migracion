<?php

interface IAuthResult
{
    function  getToken(): string;
    function  getUserId(): string;
}
