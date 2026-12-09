import IVoter from "../Core/Voter/interfaces/IVoter";
import IVoteResult from "../Core/Voter/interfaces/IVoteResult";
import IVoteChecker from "../Core/Voter/interfaces/VoteChecker/IVoteChecker";
export default class SalsaChilesVoter implements IVoter {
    voteChecker: IVoteChecker;
    constructor(voteChecker: IVoteChecker);
    /**
     * Votes for a candidate
     * @param contestIdentifier
     * @param candidateIdentifier
     */
    vote(contestIdentifier: string, candidateIdentifier: string): Promise<IVoteResult>;
}
export { SalsaChilesVoter };
