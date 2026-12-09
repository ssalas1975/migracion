<?php

include_once(plugin_dir_path(__FILE__) . '../interfaces/IVoteChecker.php');
include_once(plugin_dir_path(__FILE__) . '../../gec/GECAPI.php');

/**
 * Checks against GeC API
 */
class GeCVoteChecker implements IVoteChecker
{

    private $api;

    public function __construct()
    {
        $this->api = new GECAPI();
    }

    public function canVote($uid, $contest): IVoteResult
    {
        $result  = $this->api->canVote($uid, $contest);
        return $result;
    }
}
