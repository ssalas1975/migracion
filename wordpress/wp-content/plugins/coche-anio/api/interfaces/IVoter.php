<?php
require_once('IVoteResult.php');

interface IVoter
{
    public function vote($participant, $contest, $candidate): IVoteResult;
}
