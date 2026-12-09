<?php

require_once('implementations/GeCVoteChecker.php');
require_once('implementations/GeCVoter.php');
require_once('implementations/GeCAuthorizer.php');

add_action('rest_api_init', function () {
    register_rest_route('vocce/v1', '/check-vote', array('methods' => 'POST', 'callback' => 'vcsc_handle_check_vote',));
    register_rest_route('vocce/v1', '/vote', array('methods' => 'POST', 'callback' => 'vcsc_handle_vote',));
    register_rest_route('vocce/v1', '/login', array('methods' => 'POST', 'callback' => 'vcsc_handle_login',));
});


function vcsc_handle_vote($data)
{
    if (isset($data["participant"]) && isset($data["contest"]) && isset($data["candidate"])) {
        
        $voteChecker = new GeCVoteChecker();
        $participant = json_decode(json_encode($data["participant"]));
        $canVote = $voteChecker->canVote($participant->extra->gecData->user_id, $data["contest"]);

        if ($canVote->getResult()) {
            $voter = new GeCVoter($voteChecker);
            return $voter->vote($participant, $data["contest"], $data["candidate"]);
        }
    }

    return new WP_REST_Response(false, 401);
}


function vcsc_handle_check_vote($data)
{
    if (isset($data["uid"]) && isset($data["contest"])) {
        $voteChecker = new GeCVoteChecker();
        return $voteChecker->canVote($data["uid"], $data["contest"]);
    }

    return new WP_REST_Response(false, 401);
}

function vcsc_handle_login($data)
{
    if (isset($data["uid"]) && isset($data["email"]) && isset($data["nickname"])) {
        $authorizer = new GeCAuthorizer($data["uid"], $data["email"], $data["nickname"]);
        return  $authorizer->login();
    }

    return new WP_REST_Response(false, 401);
}
