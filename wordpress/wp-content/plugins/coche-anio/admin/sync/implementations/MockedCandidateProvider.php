<?php

include_once(plugin_dir_path(__FILE__) . '../interfaces/ICandidateProvider.php');
include_once(plugin_dir_path(__FILE__) . './Candidate.php');

/**
 * Creates 10 mocked participants
 */
class MockedCandidateProvider implements ICandidateProvider
{

    function getCandidates(): array
    {
        $participants = array();

        for ($i = 0; $i < 100; $i++) {
            array_push($participants, new Candidate($i, "candidate " . $i));
        }

        return $participants;
    }
}
