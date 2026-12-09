<?php

/**
 * This class implements the IVoteResult interface
 */
class VoteResult implements IVoteResult
{

    public $result;
    public $message;

    function __construct($result, $message)
    {
        $this->result = $result;
        $this->message = $message;
    }

    function  getResult(): bool
    {
        return $this->result;
    }

    function  getMessage(): string
    {
        return $this->message;
    }
}
