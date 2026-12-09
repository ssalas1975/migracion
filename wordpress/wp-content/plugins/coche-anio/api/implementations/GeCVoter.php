<?php

include_once(plugin_dir_path(__FILE__) . '../interfaces/IVoteResult.php');
include_once(plugin_dir_path(__FILE__) . '../interfaces/IVoteChecker.php');
include_once(plugin_dir_path(__FILE__) . '../interfaces/IVoter.php');

class GeCVoter implements IVoter
{

    private $voteChecker;
    private $api;

    function __construct(IVoteChecker $voteChecker)
    {
        $this->voteChecker = $voteChecker;
        $this->api = new GECAPI();
    }


    public function vote($participant, $contest, $candidate): IVoteResult
    {
        $checkResult =  $this->voteChecker->canVote($participant->id, $contest);

        if ($checkResult->getResult() == true) {
            return $this->api->vote($participant, $contest, $candidate);
        }

        return new VoteResult(false, $checkResult->getMessage());
    }
}
