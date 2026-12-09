import IVoter from "../interfaces/IVoter";
import IVoteResult from "../interfaces/IVoteResult";
import IVoteChecker from "../interfaces/VoteChecker/IVoteChecker";
export default class DefaultVoter implements IVoter {
    voteChecker: IVoteChecker;
    constructor(voteChecker: IVoteChecker);
    /**
     * Votes for a candidate
     * @param contestIdentifier
     * @param candidateIdentifier
     */
    vote(contestIdentifier: string, candidateIdentifier: string): Promise<IVoteResult>;
}
export { DefaultVoter };
