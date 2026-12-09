import IParticipant from "../Core/Participant/interfaces/IParticipant";
import IParticipantDataProvider from "../Core/Participant/interfaces/IParticipantDataProvider";
import IVoteResult from "../Core/Voter/interfaces/IVoteResult";
import IVoteChecker from "../Core/Voter/interfaces/VoteChecker/IVoteChecker";
export default class DefaultVoteChecker implements IVoteChecker {
    participantDataProvider: IParticipantDataProvider;
    endpoint: string;
    constructor(participantDataProvider: IParticipantDataProvider);
    /**
     * Check if current user can vote
     * @param contestIdentifier
     * @param candidateIdentifier
     * @returns
     */
    canVote(contestIdentifier: string, candidateIdentifier: string): Promise<IVoteResult>;
    /**
     * Calls to WP api to check if user can vote
     */
    call(participant: IParticipant, contestIdentifier: string, candidateIdentifier: string): Promise<IVoteResult>;
    /**
     * Handles response and return IVoteResult
     * @param response
     * @returns
     */
    handleResponse(response: Response): Promise<IVoteResult>;
}
export { DefaultVoteChecker };
