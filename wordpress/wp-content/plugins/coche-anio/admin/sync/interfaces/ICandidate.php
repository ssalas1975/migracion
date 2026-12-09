<?php


interface ICandidate
{
    function getParticipantId(): string;
    function getContestId(): string;
    function getName(): string;
}
