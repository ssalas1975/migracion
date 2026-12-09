<?php

require_once('IVoteResult.php');

interface IVoteChecker
{
    function canVote($uid, $contest): IVoteResult;
}
