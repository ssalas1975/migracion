<?php
include_once(plugin_dir_path(__FILE__) . '../interfaces/ICandidate.php');

/**
 * 
 */
class Candidate implements ICandidate
{
    public $participant_id;
    public $contest_id;
    public $name;


    function __construct($contest_id, $participant_id, $name)
    {
        $this->contest_id = $contest_id;
        $this->participant_id = $participant_id;
        $this->name = $name;
    }

    function getContestId(): string
    {
        return $this->contest_id;
    }

    function getParticipantId(): string
    {
        return $this->participant_id;
    }

    function getName(): string
    {
        return $this->name;
    }
}
