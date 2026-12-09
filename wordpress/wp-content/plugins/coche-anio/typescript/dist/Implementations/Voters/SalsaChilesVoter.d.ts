import IParticipantDataProvider from "../../Core/Participant/interfaces/IParticipantDataProvider";
import IVoter from "../../Core/Voter/interfaces/IVoter";
import IVoteResult from "../../Core/Voter/interfaces/IVoteResult";
import IVoteChecker from "../../Core/Voter/interfaces/VoteChecker/IVoteChecker";
import IVoteStorager from "../../Core/VoteStorager/IVoteStorager";
import GigyaParticipant from "../ParticipantProviders/GeC/Gigya/GigyaParticipant";
export default class SalsaChilesVoter implements IVoter {
    voteChecker: IVoteChecker;
    storager?: IVoteStorager;
    participantDataProvider: IParticipantDataProvider<GigyaParticipant>;
    endpoint: string;
    constructor(participantDataProvider: IParticipantDataProvider<GigyaParticipant>, voteChecker: IVoteChecker, storager?: IVoteStorager);
    /**
     * Votes for a candidate
     * @param contestIdentifier
     * @param candidateIdentifier
     */
    vote(contestIdentifier: string, candidateIdentifier: string): Promise<IVoteResult>;
    /**
     * Votes a candidate
     */
    call(participant: GigyaParticipant, contestIdentifier: string, candidateIdentifier: string): Promise<IVoteResult>;
    /**
     * Handles response and return IVoteResult
     * @param response
     * @returns
     */
    handleResponse(participant: GigyaParticipant, contestIdentifier: string, candidateIdentifier: string, response: Response): Promise<IVoteResult>;
    /**
     * Storage vote
     * @param participant
     * @param candidateIdentifier
     */
    saveToStorage(participant: GigyaParticipant, contestId: string, candidateIdentifier: string): void;
    /**
     * Gets the root path from the current URL
     * @returns
     */
    getEndpointPath(): string;
}
export { SalsaChilesVoter };
