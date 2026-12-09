import IParticipantDataProvider from "../../Core/Participant/interfaces/IParticipantDataProvider";
import IVoteResult from "../../Core/Voter/interfaces/IVoteResult";
import IVoteChecker from "../../Core/Voter/interfaces/VoteChecker/IVoteChecker";
import GigyaParticipant from "../ParticipantProviders/GeC/Gigya/GigyaParticipant";
export default class GeCVoteChecker implements IVoteChecker {
    participantDataProvider: IParticipantDataProvider<GigyaParticipant>;
    endpoint: string;
    constructor(participantDataProvider: IParticipantDataProvider<GigyaParticipant>);
    /**
     * Check if current user can vote
     * @param contestIdentifier
     * @param candidateIdentifier
     * @returns
     */
    canVote(contestIdentifier: string): Promise<IVoteResult>;
    /**
     * Calls to WP api to check if user can vote
     */
    call(participant: GigyaParticipant, contestIdentifier: string): Promise<IVoteResult>;
    /**
     * Handles response and return IVoteResult
     * @param response
     * @returns
     */
    handleResponse(response: Response): Promise<IVoteResult>;
    /**
     * Gets the root path from the current URL
     * @returns
     */
    getEndpointPath(): string;
}
export { GeCVoteChecker };
