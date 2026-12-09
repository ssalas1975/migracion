import IParticipantDataProvider from "../Core/Participant/interfaces/IParticipantDataProvider";
import IVoteResult from "../Core/Voter/interfaces/IVoteResult";
import IVoteChecker from "../Core/Voter/interfaces/VoteChecker/IVoteChecker";
export default class GigyaVoteChecker implements IVoteChecker {
    participantDataProvider: IParticipantDataProvider;
    constructor(participantDataProvider: IParticipantDataProvider);
    canVote(contestIdentifier: string, candidateIdentifier: string): Promise<IVoteResult>;
}
export { GigyaVoteChecker };
