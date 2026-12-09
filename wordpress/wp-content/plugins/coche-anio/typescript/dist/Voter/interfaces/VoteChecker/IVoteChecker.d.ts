import IVoteResult from "../IVoteResult";
export default interface IVoteChecker {
    canVote(contestIdentifier: string, candidateIdentifier: string): Promise<IVoteResult>;
}
export { IVoteChecker };
