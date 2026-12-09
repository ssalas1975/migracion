import IVoteResult from "./IVoteResult";

export default interface IVoter {
  vote(contestIdentifier: string, candidateIdentifier: string): Promise<IVoteResult>;
}

export { IVoter };
