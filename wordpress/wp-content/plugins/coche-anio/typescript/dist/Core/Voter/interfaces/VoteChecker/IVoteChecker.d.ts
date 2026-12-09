import IVoteResult from "../IVoteResult";
export default interface IVoteChecker {
    canVote(contestIdentifier: string): Promise<IVoteResult>;
}
export { IVoteChecker };
